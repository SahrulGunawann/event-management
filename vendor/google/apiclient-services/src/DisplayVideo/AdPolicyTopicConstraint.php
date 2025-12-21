<?php


namespace Google\Service\DisplayVideo;

class AdPolicyTopicConstraint extends \Google\Model
{
  protected $certificateDomainMismatchCountryListType = AdPolicyTopicConstraintAdPolicyCountryConstraintList::class;
  protected $certificateDomainMismatchCountryListDataType = '';
  protected $certificateMissingCountryListType = AdPolicyTopicConstraintAdPolicyCountryConstraintList::class;
  protected $certificateMissingCountryListDataType = '';
  protected $countryConstraintType = AdPolicyTopicConstraintAdPolicyCountryConstraintList::class;
  protected $countryConstraintDataType = '';
  protected $globalCertificateDomainMismatchType = AdPolicyTopicConstraintAdPolicyGlobalCertificateDomainMismatchConstraint::class;
  protected $globalCertificateDomainMismatchDataType = '';
  protected $globalCertificateMissingType = AdPolicyTopicConstraintAdPolicyGlobalCertificateMissingConstraint::class;
  protected $globalCertificateMissingDataType = '';
  
  public $requestCertificateFormLink;
  protected $resellerConstraintType = AdPolicyTopicConstraintAdPolicyResellerConstraint::class;
  protected $resellerConstraintDataType = '';

  
  public function setCertificateDomainMismatchCountryList(AdPolicyTopicConstraintAdPolicyCountryConstraintList $certificateDomainMismatchCountryList)
  {
    $this->certificateDomainMismatchCountryList = $certificateDomainMismatchCountryList;
  }
  
  public function getCertificateDomainMismatchCountryList()
  {
    return $this->certificateDomainMismatchCountryList;
  }
  
  public function setCertificateMissingCountryList(AdPolicyTopicConstraintAdPolicyCountryConstraintList $certificateMissingCountryList)
  {
    $this->certificateMissingCountryList = $certificateMissingCountryList;
  }
  
  public function getCertificateMissingCountryList()
  {
    return $this->certificateMissingCountryList;
  }
  
  public function setCountryConstraint(AdPolicyTopicConstraintAdPolicyCountryConstraintList $countryConstraint)
  {
    $this->countryConstraint = $countryConstraint;
  }
  
  public function getCountryConstraint()
  {
    return $this->countryConstraint;
  }
  
  public function setGlobalCertificateDomainMismatch(AdPolicyTopicConstraintAdPolicyGlobalCertificateDomainMismatchConstraint $globalCertificateDomainMismatch)
  {
    $this->globalCertificateDomainMismatch = $globalCertificateDomainMismatch;
  }
  
  public function getGlobalCertificateDomainMismatch()
  {
    return $this->globalCertificateDomainMismatch;
  }
  
  public function setGlobalCertificateMissing(AdPolicyTopicConstraintAdPolicyGlobalCertificateMissingConstraint $globalCertificateMissing)
  {
    $this->globalCertificateMissing = $globalCertificateMissing;
  }
  
  public function getGlobalCertificateMissing()
  {
    return $this->globalCertificateMissing;
  }
  
  public function setRequestCertificateFormLink($requestCertificateFormLink)
  {
    $this->requestCertificateFormLink = $requestCertificateFormLink;
  }
  
  public function getRequestCertificateFormLink()
  {
    return $this->requestCertificateFormLink;
  }
  
  public function setResellerConstraint(AdPolicyTopicConstraintAdPolicyResellerConstraint $resellerConstraint)
  {
    $this->resellerConstraint = $resellerConstraint;
  }
  
  public function getResellerConstraint()
  {
    return $this->resellerConstraint;
  }
}


class_alias(AdPolicyTopicConstraint::class, 'Google_Service_DisplayVideo_AdPolicyTopicConstraint');
