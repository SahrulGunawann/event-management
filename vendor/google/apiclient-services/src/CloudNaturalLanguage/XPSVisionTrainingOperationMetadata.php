<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSVisionTrainingOperationMetadata extends \Google\Model
{
  protected $explanationUsageType = InfraUsage::class;
  protected $explanationUsageDataType = '';

  
  public function setExplanationUsage(InfraUsage $explanationUsage)
  {
    $this->explanationUsage = $explanationUsage;
  }
  
  public function getExplanationUsage()
  {
    return $this->explanationUsage;
  }
}


class_alias(XPSVisionTrainingOperationMetadata::class, 'Google_Service_CloudNaturalLanguage_XPSVisionTrainingOperationMetadata');
