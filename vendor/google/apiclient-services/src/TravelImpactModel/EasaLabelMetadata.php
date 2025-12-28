<?php


namespace Google\Service\TravelImpactModel;

class EasaLabelMetadata extends \Google\Model
{
  protected $labelExpiryDateType = Date::class;
  protected $labelExpiryDateDataType = '';
  protected $labelIssueDateType = Date::class;
  protected $labelIssueDateDataType = '';
  
  public $labelVersion;
  
  public $safDiscountPercentage;

  
  public function setLabelExpiryDate(Date $labelExpiryDate)
  {
    $this->labelExpiryDate = $labelExpiryDate;
  }
  
  public function getLabelExpiryDate()
  {
    return $this->labelExpiryDate;
  }
  
  public function setLabelIssueDate(Date $labelIssueDate)
  {
    $this->labelIssueDate = $labelIssueDate;
  }
  
  public function getLabelIssueDate()
  {
    return $this->labelIssueDate;
  }
  
  public function setLabelVersion($labelVersion)
  {
    $this->labelVersion = $labelVersion;
  }
  
  public function getLabelVersion()
  {
    return $this->labelVersion;
  }
  public function setSafDiscountPercentage($safDiscountPercentage)
  {
    $this->safDiscountPercentage = $safDiscountPercentage;
  }
  public function getSafDiscountPercentage()
  {
    return $this->safDiscountPercentage;
  }
}


class_alias(EasaLabelMetadata::class, 'Google_Service_TravelImpactModel_EasaLabelMetadata');
