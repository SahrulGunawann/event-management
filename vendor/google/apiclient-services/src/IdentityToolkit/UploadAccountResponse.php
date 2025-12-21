<?php


namespace Google\Service\IdentityToolkit;

class UploadAccountResponse extends \Google\Collection
{
  protected $collection_key = 'error';
  protected $errorType = UploadAccountResponseError::class;
  protected $errorDataType = 'array';
  
  public $kind;

  
  public function setError($error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(UploadAccountResponse::class, 'Google_Service_IdentityToolkit_UploadAccountResponse');
