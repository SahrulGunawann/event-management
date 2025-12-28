<?php


namespace Google\Service\IAMCredentials;

class SignBlobRequest extends \Google\Collection
{
  protected $collection_key = 'delegates';
  
  public $delegates;
  
  public $payload;

  
  public function setDelegates($delegates)
  {
    $this->delegates = $delegates;
  }
  
  public function getDelegates()
  {
    return $this->delegates;
  }
  
  public function setPayload($payload)
  {
    $this->payload = $payload;
  }
  
  public function getPayload()
  {
    return $this->payload;
  }
}


class_alias(SignBlobRequest::class, 'Google_Service_IAMCredentials_SignBlobRequest');
