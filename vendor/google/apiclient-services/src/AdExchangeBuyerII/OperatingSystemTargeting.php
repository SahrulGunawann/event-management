<?php


namespace Google\Service\AdExchangeBuyerII;

class OperatingSystemTargeting extends \Google\Model
{
  protected $operatingSystemCriteriaType = CriteriaTargeting::class;
  protected $operatingSystemCriteriaDataType = '';
  protected $operatingSystemVersionCriteriaType = CriteriaTargeting::class;
  protected $operatingSystemVersionCriteriaDataType = '';

  
  public function setOperatingSystemCriteria(CriteriaTargeting $operatingSystemCriteria)
  {
    $this->operatingSystemCriteria = $operatingSystemCriteria;
  }
  
  public function getOperatingSystemCriteria()
  {
    return $this->operatingSystemCriteria;
  }
  
  public function setOperatingSystemVersionCriteria(CriteriaTargeting $operatingSystemVersionCriteria)
  {
    $this->operatingSystemVersionCriteria = $operatingSystemVersionCriteria;
  }
  
  public function getOperatingSystemVersionCriteria()
  {
    return $this->operatingSystemVersionCriteria;
  }
}


class_alias(OperatingSystemTargeting::class, 'Google_Service_AdExchangeBuyerII_OperatingSystemTargeting');
