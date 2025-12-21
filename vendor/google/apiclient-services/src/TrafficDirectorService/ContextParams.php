<?php


namespace Google\Service\TrafficDirectorService;

class ContextParams extends \Google\Model
{
  
  public $params;

  
  public function setParams($params)
  {
    $this->params = $params;
  }
  
  public function getParams()
  {
    return $this->params;
  }
}


class_alias(ContextParams::class, 'Google_Service_TrafficDirectorService_ContextParams');
