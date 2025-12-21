<?php


namespace Google\Service\CloudFunctions;

class CallFunctionRequest extends \Google\Model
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


class_alias(CallFunctionRequest::class, 'Google_Service_CloudFunctions_CallFunctionRequest');
