<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

/*
 |--------------------------------------------------------------------------
 | Asset Versioning (overrides Constants.php fallback)
 |--------------------------------------------------------------------------
 |
 | Common.php runs AFTER .env is loaded by CI4's DotEnv, so getenv()
 | can read ASSET_VERSION from .env. Constants.php runs BEFORE DotEnv,
 | which is why we define it here instead.
 |
 */
if (! defined('ASSET_VERSION')) {
    define('ASSET_VERSION', getenv('ASSET_VERSION') ?: '4.0.0');
}
