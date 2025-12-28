<?php


namespace Google\Service\AndroidPublisher;

class OfferPhaseDetails extends \Google\Model
{
  protected $baseDetailsType = BaseDetails::class;
  protected $baseDetailsDataType = '';
  protected $freeTrialDetailsType = FreeTrialDetails::class;
  protected $freeTrialDetailsDataType = '';
  protected $introductoryPriceDetailsType = IntroductoryPriceDetails::class;
  protected $introductoryPriceDetailsDataType = '';
  protected $prorationPeriodDetailsType = ProrationPeriodDetails::class;
  protected $prorationPeriodDetailsDataType = '';

  
  public function setBaseDetails(BaseDetails $baseDetails)
  {
    $this->baseDetails = $baseDetails;
  }
  
  public function getBaseDetails()
  {
    return $this->baseDetails;
  }
  
  public function setFreeTrialDetails(FreeTrialDetails $freeTrialDetails)
  {
    $this->freeTrialDetails = $freeTrialDetails;
  }
  
  public function getFreeTrialDetails()
  {
    return $this->freeTrialDetails;
  }
  
  public function setIntroductoryPriceDetails(IntroductoryPriceDetails $introductoryPriceDetails)
  {
    $this->introductoryPriceDetails = $introductoryPriceDetails;
  }
  
  public function getIntroductoryPriceDetails()
  {
    return $this->introductoryPriceDetails;
  }
  
  public function setProrationPeriodDetails(ProrationPeriodDetails $prorationPeriodDetails)
  {
    $this->prorationPeriodDetails = $prorationPeriodDetails;
  }
  
  public function getProrationPeriodDetails()
  {
    return $this->prorationPeriodDetails;
  }
}


class_alias(OfferPhaseDetails::class, 'Google_Service_AndroidPublisher_OfferPhaseDetails');
