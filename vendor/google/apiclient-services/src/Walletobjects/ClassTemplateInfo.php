<?php


namespace Google\Service\Walletobjects;

class ClassTemplateInfo extends \Google\Model
{
  protected $cardBarcodeSectionDetailsType = CardBarcodeSectionDetails::class;
  protected $cardBarcodeSectionDetailsDataType = '';
  protected $cardTemplateOverrideType = CardTemplateOverride::class;
  protected $cardTemplateOverrideDataType = '';
  protected $detailsTemplateOverrideType = DetailsTemplateOverride::class;
  protected $detailsTemplateOverrideDataType = '';
  protected $listTemplateOverrideType = ListTemplateOverride::class;
  protected $listTemplateOverrideDataType = '';

  
  public function setCardBarcodeSectionDetails(CardBarcodeSectionDetails $cardBarcodeSectionDetails)
  {
    $this->cardBarcodeSectionDetails = $cardBarcodeSectionDetails;
  }
  
  public function getCardBarcodeSectionDetails()
  {
    return $this->cardBarcodeSectionDetails;
  }
  
  public function setCardTemplateOverride(CardTemplateOverride $cardTemplateOverride)
  {
    $this->cardTemplateOverride = $cardTemplateOverride;
  }
  
  public function getCardTemplateOverride()
  {
    return $this->cardTemplateOverride;
  }
  
  public function setDetailsTemplateOverride(DetailsTemplateOverride $detailsTemplateOverride)
  {
    $this->detailsTemplateOverride = $detailsTemplateOverride;
  }
  
  public function getDetailsTemplateOverride()
  {
    return $this->detailsTemplateOverride;
  }
  
  public function setListTemplateOverride(ListTemplateOverride $listTemplateOverride)
  {
    $this->listTemplateOverride = $listTemplateOverride;
  }
  
  public function getListTemplateOverride()
  {
    return $this->listTemplateOverride;
  }
}


class_alias(ClassTemplateInfo::class, 'Google_Service_Walletobjects_ClassTemplateInfo');
