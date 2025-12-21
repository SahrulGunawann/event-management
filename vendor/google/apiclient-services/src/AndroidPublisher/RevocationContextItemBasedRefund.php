<?php


namespace Google\Service\AndroidPublisher;

class RevocationContextItemBasedRefund extends \Google\Model
{
  
  public $productId;

  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(RevocationContextItemBasedRefund::class, 'Google_Service_AndroidPublisher_RevocationContextItemBasedRefund');
