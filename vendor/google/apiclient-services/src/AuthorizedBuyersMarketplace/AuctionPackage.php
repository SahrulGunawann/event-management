<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class AuctionPackage extends \Google\Collection
{
  protected $collection_key = 'subscribedMediaPlanners';
  
  public $createTime;
  
  public $creator;
  
  public $dealOwnerSeatId;
  
  public $description;
  
  public $displayName;
  
  public $eligibleSeatIds;
  protected $floorPriceCpmType = Money::class;
  protected $floorPriceCpmDataType = '';
  
  public $name;
  
  public $subscribedBuyers;
  
  public $subscribedClients;
  protected $subscribedMediaPlannersType = MediaPlanner::class;
  protected $subscribedMediaPlannersDataType = 'array';
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDealOwnerSeatId($dealOwnerSeatId)
  {
    $this->dealOwnerSeatId = $dealOwnerSeatId;
  }
  
  public function getDealOwnerSeatId()
  {
    return $this->dealOwnerSeatId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEligibleSeatIds($eligibleSeatIds)
  {
    $this->eligibleSeatIds = $eligibleSeatIds;
  }
  
  public function getEligibleSeatIds()
  {
    return $this->eligibleSeatIds;
  }
  
  public function setFloorPriceCpm(Money $floorPriceCpm)
  {
    $this->floorPriceCpm = $floorPriceCpm;
  }
  
  public function getFloorPriceCpm()
  {
    return $this->floorPriceCpm;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSubscribedBuyers($subscribedBuyers)
  {
    $this->subscribedBuyers = $subscribedBuyers;
  }
  
  public function getSubscribedBuyers()
  {
    return $this->subscribedBuyers;
  }
  
  public function setSubscribedClients($subscribedClients)
  {
    $this->subscribedClients = $subscribedClients;
  }
  
  public function getSubscribedClients()
  {
    return $this->subscribedClients;
  }
  
  public function setSubscribedMediaPlanners($subscribedMediaPlanners)
  {
    $this->subscribedMediaPlanners = $subscribedMediaPlanners;
  }
  
  public function getSubscribedMediaPlanners()
  {
    return $this->subscribedMediaPlanners;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(AuctionPackage::class, 'Google_Service_AuthorizedBuyersMarketplace_AuctionPackage');
