<?php


namespace Google\Service\CloudHealthcare;

class RollbackHl7V2MessagesResponse extends \Google\Model
{
  
  public $hl7v2Store;

  
  public function setHl7v2Store($hl7v2Store)
  {
    $this->hl7v2Store = $hl7v2Store;
  }
  
  public function getHl7v2Store()
  {
    return $this->hl7v2Store;
  }
}


class_alias(RollbackHl7V2MessagesResponse::class, 'Google_Service_CloudHealthcare_RollbackHl7V2MessagesResponse');
