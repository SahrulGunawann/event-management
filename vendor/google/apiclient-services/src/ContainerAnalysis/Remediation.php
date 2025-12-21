<?php


namespace Google\Service\ContainerAnalysis;

class Remediation extends \Google\Model
{
  
  public const REMEDIATION_TYPE_REMEDIATION_TYPE_UNSPECIFIED = 'REMEDIATION_TYPE_UNSPECIFIED';
  
  public const REMEDIATION_TYPE_MITIGATION = 'MITIGATION';
  
  public const REMEDIATION_TYPE_NO_FIX_PLANNED = 'NO_FIX_PLANNED';
  
  public const REMEDIATION_TYPE_NONE_AVAILABLE = 'NONE_AVAILABLE';
  
  public const REMEDIATION_TYPE_VENDOR_FIX = 'VENDOR_FIX';
  
  public const REMEDIATION_TYPE_WORKAROUND = 'WORKAROUND';
  
  public $details;
  
  public $remediationType;
  protected $remediationUriType = RelatedUrl::class;
  protected $remediationUriDataType = '';

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setRemediationType($remediationType)
  {
    $this->remediationType = $remediationType;
  }
  
  public function getRemediationType()
  {
    return $this->remediationType;
  }
  
  public function setRemediationUri(RelatedUrl $remediationUri)
  {
    $this->remediationUri = $remediationUri;
  }
  
  public function getRemediationUri()
  {
    return $this->remediationUri;
  }
}


class_alias(Remediation::class, 'Google_Service_ContainerAnalysis_Remediation');
