<?php


namespace Google\Service\RealTimeBidding;

class PolicyTopicEntry extends \Google\Collection
{
  protected $collection_key = 'evidences';
  protected $evidencesType = PolicyTopicEvidence::class;
  protected $evidencesDataType = 'array';
  
  public $helpCenterUrl;
  
  public $missingCertificate;
  
  public $policyTopic;

  
  public function setEvidences($evidences)
  {
    $this->evidences = $evidences;
  }
  
  public function getEvidences()
  {
    return $this->evidences;
  }
  
  public function setHelpCenterUrl($helpCenterUrl)
  {
    $this->helpCenterUrl = $helpCenterUrl;
  }
  
  public function getHelpCenterUrl()
  {
    return $this->helpCenterUrl;
  }
  
  public function setMissingCertificate($missingCertificate)
  {
    $this->missingCertificate = $missingCertificate;
  }
  
  public function getMissingCertificate()
  {
    return $this->missingCertificate;
  }
  
  public function setPolicyTopic($policyTopic)
  {
    $this->policyTopic = $policyTopic;
  }
  
  public function getPolicyTopic()
  {
    return $this->policyTopic;
  }
}


class_alias(PolicyTopicEntry::class, 'Google_Service_RealTimeBidding_PolicyTopicEntry');
