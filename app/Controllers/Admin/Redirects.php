<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RedirectModel;

class Redirects extends BaseController
{
    private RedirectModel $model;

    public function __construct()
    {
        $this->model = new RedirectModel();
    }

    public function index()
    {
        $redirects = $this->model->orderBy('id', 'DESC')->findAll();

        return view('admin/redirects/index', [
            'title'     => lang('App.redirects_manager'),
            'redirects' => $redirects,
        ]);
    }

    public function store()
    {
        $data = [
            'source_url'    => $this->normaliseSource($this->request->getPost('source_url')),
            'target_url'    => trim($this->request->getPost('target_url') ?? ''),
            'redirect_type' => (int) ($this->request->getPost('redirect_type') ?? 301),
            'is_active'     => (int) ($this->request->getPost('is_active') ?? 1),
        ];

        // Prevent duplicate source paths
        $existing = $this->model->where('source_url', $data['source_url'])->first();
        if ($existing) {
            return redirect()->to('admin/redirects')
                ->with('error', lang('App.redirect_source_exists'));
        }

        if (! $this->model->insert($data)) {
            return redirect()->to('admin/redirects')
                ->with('error', lang('App.redirect_save_failed'));
        }

        $this->clearRedirectCache();
        log_activity('redirect_created', sprintf('Created redirect: %s → %s [%d]', $data['source_url'], $data['target_url'], $data['redirect_type']));

        return redirect()->to('admin/redirects')
            ->with('message', lang('App.redirect_created'));
    }

    public function edit(int $id)
    {
        $redirect = $this->model->find($id);
        if (! $redirect) {
            return redirect()->to('admin/redirects')->with('error', lang('App.not_found'));
        }

        return view('admin/redirects/edit', [
            'title'    => lang('App.redirects_edit'),
            'redirect' => $redirect,
        ]);
    }

    public function update(int $id)
    {
        $redirect = $this->model->find($id);
        if (! $redirect) {
            return redirect()->to('admin/redirects')->with('error', lang('App.not_found'));
        }

        $data = [
            'source_url'    => $this->normaliseSource($this->request->getPost('source_url')),
            'target_url'    => trim($this->request->getPost('target_url') ?? ''),
            'redirect_type' => (int) ($this->request->getPost('redirect_type') ?? 301),
            'is_active'     => (int) ($this->request->getPost('is_active') ?? 1),
        ];

        // Prevent duplicate source paths (exclude self)
        $existing = $this->model
            ->where('source_url', $data['source_url'])
            ->where('id !=', $id)
            ->first();

        if ($existing) {
            return redirect()->to("admin/redirects/edit/{$id}")
                ->with('error', lang('App.redirect_source_exists'));
        }

        $this->model->update($id, $data);
        $this->clearRedirectCache();
        log_activity('redirect_updated', sprintf('Updated redirect #%d: %s → %s [%d]', $id, $data['source_url'], $data['target_url'], $data['redirect_type']));

        return redirect()->to('admin/redirects')
            ->with('message', lang('App.redirect_updated'));
    }

    public function delete(int $id)
    {
        $redirect = $this->model->find($id);
        if ($redirect) {
            $this->model->delete($id);
            $this->clearRedirectCache();
            log_activity('redirect_deleted', sprintf('Deleted redirect #%d: %s', $id, $redirect['source_url']));
        }

        return redirect()->to('admin/redirects')
            ->with('message', lang('App.redirect_deleted'));
    }

    // --------------------------------------------------------
    // Helpers
    // --------------------------------------------------------

    /**
     * Normalise source URL to always start with / and strip the host.
     * Rejects any attempts to inject external URLs as source.
     */
    private function normaliseSource(string $raw): string
    {
        $raw = trim($raw);

        // Strip scheme + host if someone pasted a full URL
        if (preg_match('/^https?:\/\//i', $raw)) {
            $parsed = parse_url($raw);
            $raw    = ($parsed['path'] ?? '/') . (isset($parsed['query']) ? '?' . $parsed['query'] : '');
        }

        // Ensure leading slash
        return '/' . ltrim($raw, '/');
    }

    /**
     * Purge the cached redirect map so the filter picks up the change.
     */
    private function clearRedirectCache(): void
    {
        \Config\Services::cache()->delete('redirect_map');
    }
}
