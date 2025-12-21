<?php


namespace Google\Service\ParameterManager;

class ParameterVersionPayload extends \Google\Model
{
  
  public $data;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
}


class_alias(ParameterVersionPayload::class, 'Google_Service_ParameterManager_ParameterVersionPayload');
