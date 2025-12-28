<?php


namespace Google\Service\Walletobjects;

class ModifyLinkedOfferObjectsRequest extends \Google\Model
{
  protected $linkedOfferObjectIdsType = ModifyLinkedOfferObjects::class;
  protected $linkedOfferObjectIdsDataType = '';

  
  public function setLinkedOfferObjectIds(ModifyLinkedOfferObjects $linkedOfferObjectIds)
  {
    $this->linkedOfferObjectIds = $linkedOfferObjectIds;
  }
  
  public function getLinkedOfferObjectIds()
  {
    return $this->linkedOfferObjectIds;
  }
}


class_alias(ModifyLinkedOfferObjectsRequest::class, 'Google_Service_Walletobjects_ModifyLinkedOfferObjectsRequest');
