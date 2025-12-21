<?php


namespace Google\Service\AndroidPublisher;

class ProductPurchasesAcknowledgeRequest extends \Google\Model
{
  
  public $developerPayload;

  
  public function setDeveloperPayload($developerPayload)
  {
    $this->developerPayload = $developerPayload;
  }
  
  public function getDeveloperPayload()
  {
    return $this->developerPayload;
  }
}


class_alias(ProductPurchasesAcknowledgeRequest::class, 'Google_Service_AndroidPublisher_ProductPurchasesAcknowledgeRequest');
