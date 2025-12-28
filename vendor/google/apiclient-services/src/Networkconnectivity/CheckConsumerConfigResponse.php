<?php


namespace Google\Service\Networkconnectivity;

class CheckConsumerConfigResponse extends \Google\Collection
{
  protected $collection_key = 'errors';
  
  public $errors;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
}


class_alias(CheckConsumerConfigResponse::class, 'Google_Service_Networkconnectivity_CheckConsumerConfigResponse');
