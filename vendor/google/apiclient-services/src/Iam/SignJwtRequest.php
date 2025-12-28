<?php


namespace Google\Service\Iam;

class SignJwtRequest extends \Google\Model
{
  
  public $payload;

  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(SignJwtRequest::class, 'Google_Service_Iam_SignJwtRequest');
