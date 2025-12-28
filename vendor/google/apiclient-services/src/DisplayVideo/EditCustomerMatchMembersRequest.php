<?php


namespace Google\Service\DisplayVideo;

class EditCustomerMatchMembersRequest extends \Google\Model
{
  protected $addedContactInfoListType = ContactInfoList::class;
  protected $addedContactInfoListDataType = '';
  protected $addedMobileDeviceIdListType = MobileDeviceIdList::class;
  protected $addedMobileDeviceIdListDataType = '';
  
  public $advertiserId;
  protected $removedContactInfoListType = ContactInfoList::class;
  protected $removedContactInfoListDataType = '';
  protected $removedMobileDeviceIdListType = MobileDeviceIdList::class;
  protected $removedMobileDeviceIdListDataType = '';

  
  public function setAddedContactInfoList(ContactInfoList $addedContactInfoList)
  {
    $this->addedContactInfoList = $addedContactInfoList;
  }
  
  public function getAddedContactInfoList()
  {
    return $this->addedContactInfoList;
  }
  
  public function setAddedMobileDeviceIdList(MobileDeviceIdList $addedMobileDeviceIdList)
  {
    $this->addedMobileDeviceIdList = $addedMobileDeviceIdList;
  }
  
  public function getAddedMobileDeviceIdList()
  {
    return $this->addedMobileDeviceIdList;
  }
  
  public function setAdvertiserId($advertiserId)
  {
    $this->advertiserId = $advertiserId;
  }
  
  public function getAdvertiserId()
  {
    return $this->advertiserId;
  }
  
  public function setRemovedContactInfoList(ContactInfoList $removedContactInfoList)
  {
    $this->removedContactInfoList = $removedContactInfoList;
  }
  
  public function getRemovedContactInfoList()
  {
    return $this->removedContactInfoList;
  }
  
  public function setRemovedMobileDeviceIdList(MobileDeviceIdList $removedMobileDeviceIdList)
  {
    $this->removedMobileDeviceIdList = $removedMobileDeviceIdList;
  }
  
  public function getRemovedMobileDeviceIdList()
  {
    return $this->removedMobileDeviceIdList;
  }
}


class_alias(EditCustomerMatchMembersRequest::class, 'Google_Service_DisplayVideo_EditCustomerMatchMembersRequest');
