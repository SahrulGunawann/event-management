<?php


namespace Google\Auth;


interface GetQuotaProjectInterface
{
    const X_GOOG_USER_PROJECT_HEADER = 'X-Goog-User-Project';

    
    public function getQuotaProject();
}
