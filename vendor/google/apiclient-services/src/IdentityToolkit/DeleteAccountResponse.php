<?php


namespace Google\Service\IdentityToolkit;

class DeleteAccountResponse extends \Google\Model
{
  
  public $kind;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(DeleteAccountResponse::class, 'Google_Service_IdentityToolkit_DeleteAccountResponse');
