<?php


namespace Google\Service\ShoppingContent;

class LiaCountrySettings extends \Google\Model
{
  protected $aboutType = LiaAboutPageSettings::class;
  protected $aboutDataType = '';
  
  public $country;
  
  public $hostedLocalStorefrontActive;
  protected $inventoryType = LiaInventorySettings::class;
  protected $inventoryDataType = '';
  protected $omnichannelExperienceType = LiaOmnichannelExperience::class;
  protected $omnichannelExperienceDataType = '';
  protected $onDisplayToOrderType = LiaOnDisplayToOrderSettings::class;
  protected $onDisplayToOrderDataType = '';
  protected $posDataProviderType = LiaPosDataProvider::class;
  protected $posDataProviderDataType = '';
  
  public $storePickupActive;

  
  public function setAbout(LiaAboutPageSettings $about)
  {
    $this->about = $about;
  }
  
  public function getAbout()
  {
    return $this->about;
  }
  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setHostedLocalStorefrontActive($hostedLocalStorefrontActive)
  {
    $this->hostedLocalStorefrontActive = $hostedLocalStorefrontActive;
  }
  
  public function getHostedLocalStorefrontActive()
  {
    return $this->hostedLocalStorefrontActive;
  }
  
  public function setInventory(LiaInventorySettings $inventory)
  {
    $this->inventory = $inventory;
  }
  
  public function getInventory()
  {
    return $this->inventory;
  }
  
  public function setOmnichannelExperience(LiaOmnichannelExperience $omnichannelExperience)
  {
    $this->omnichannelExperience = $omnichannelExperience;
  }
  
  public function getOmnichannelExperience()
  {
    return $this->omnichannelExperience;
  }
  
  public function setOnDisplayToOrder(LiaOnDisplayToOrderSettings $onDisplayToOrder)
  {
    $this->onDisplayToOrder = $onDisplayToOrder;
  }
  
  public function getOnDisplayToOrder()
  {
    return $this->onDisplayToOrder;
  }
  
  public function setPosDataProvider(LiaPosDataProvider $posDataProvider)
  {
    $this->posDataProvider = $posDataProvider;
  }
  
  public function getPosDataProvider()
  {
    return $this->posDataProvider;
  }
  
  public function setStorePickupActive($storePickupActive)
  {
    $this->storePickupActive = $storePickupActive;
  }
  
  public function getStorePickupActive()
  {
    return $this->storePickupActive;
  }
}


class_alias(LiaCountrySettings::class, 'Google_Service_ShoppingContent_LiaCountrySettings');
