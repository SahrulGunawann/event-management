<?php


namespace Google\Service\Walletobjects;

class ModifyLinkedOfferObjects extends \Google\Collection
{
  protected $collection_key = 'removeLinkedOfferObjectIds';
  
  public $addLinkedOfferObjectIds;
  
  public $removeLinkedOfferObjectIds;

  
  public function setAddLinkedOfferObjectIds($addLinkedOfferObjectIds)
  {
    $this->addLinkedOfferObjectIds = $addLinkedOfferObjectIds;
  }
  
  public function getAddLinkedOfferObjectIds()
  {
    return $this->addLinkedOfferObjectIds;
  }
  
  public function setRemoveLinkedOfferObjectIds($removeLinkedOfferObjectIds)
  {
    $this->removeLinkedOfferObjectIds = $removeLinkedOfferObjectIds;
  }
  
  public function getRemoveLinkedOfferObjectIds()
  {
    return $this->removeLinkedOfferObjectIds;
  }
}


class_alias(ModifyLinkedOfferObjects::class, 'Google_Service_Walletobjects_ModifyLinkedOfferObjects');
