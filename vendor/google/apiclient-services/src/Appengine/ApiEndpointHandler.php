<?php


namespace Google\Service\Appengine;

class ApiEndpointHandler extends \Google\Model
{
  
  public $scriptPath;

  
  public function setScriptPath($scriptPath)
  {
    $this->scriptPath = $scriptPath;
  }
  
  public function getScriptPath()
  {
    return $this->scriptPath;
  }
}


class_alias(ApiEndpointHandler::class, 'Google_Service_Appengine_ApiEndpointHandler');
