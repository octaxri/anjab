<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class App extends BaseConfig
{
    public string $baseURL = 'http://localhost:8080/';
    public array $allowedHostnames = [];
    public string $indexPage = '';
    public bool $forceGlobalSecureRequests = false;
    public $proxyIPs = '';
    public string $CSRFProtection = 'session';
    public string $tokenName = 'csrf_test_name';
    public string $headerName = 'X-CSRF-TOKEN';
    public string $cookieName = 'csrf_cookie_name';
    public int $expire = 7200;
    public bool $csrfRegenerate = true;
    public $csrfRedirect = true;
    public bool $CSRFExcludeURIs = [''];
    public ?string $CSRFTokenName = 'X-CSRF-TOKEN';
    public ?string $CSRFCookieName = 'csrf_cookie_name';
    public int $csrfExpire = 7200;
    public bool $csrfRegenerate = true;
    public $csrfRedirect = true;
    public $csrfExcludeURIs = [];
    
    public $sessionDriver = 'CodeIgniter\Session\Handlers\FileHandler';
    public $sessionCookieName = 'ci_session';
    public $sessionExpiration = 7200;
    public $sessionSavePath = WRITEPATH . 'session';
    public $sessionMatchIP = false;
    public $sessionTimeToUpdate = 300;
    public $sessionRegenerateDestroy = false;
    
    public $cacheHandler = 'file';
    public $cachePrefix = '';
    
    public $errorViewPath = WRITEPATH . 'logs';
    public $logThreshold = 4;
    public $logPath = WRITEPATH . 'logs';
    public $logFileExtension = '';
    public $logDatePerms = 0644;
    public $logFilePerms = 0644;
    
    public $viewFilters = [];
}
