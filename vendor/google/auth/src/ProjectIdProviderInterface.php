<?php


namespace Google\Auth;


interface ProjectIdProviderInterface
{
    
    public function getProjectId(?callable $httpHandler = null);
}
