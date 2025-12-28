<?php


namespace Google\Service\FirebaseManagement;

class ProductMetadata extends \Google\Collection
{
  protected $collection_key = 'warningMessages';
  
  public $warningMessages;

  
  public function setWarningMessages($warningMessages)
  {
    $this->warningMessages = $warningMessages;
  }
  
  public function getWarningMessages()
  {
    return $this->warningMessages;
  }
}


class_alias(ProductMetadata::class, 'Google_Service_FirebaseManagement_ProductMetadata');
