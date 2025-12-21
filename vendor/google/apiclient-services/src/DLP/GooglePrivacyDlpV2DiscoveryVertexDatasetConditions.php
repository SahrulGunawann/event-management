<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DiscoveryVertexDatasetConditions extends \Google\Model
{
  
  public $createdAfter;
  
  public $minAge;

  
  public function setCreatedAfter($createdAfter)
  {
    $this->createdAfter = $createdAfter;
  }
  
  public function getCreatedAfter()
  {
    return $this->createdAfter;
  }
  
  public function setMinAge($minAge)
  {
    $this->minAge = $minAge;
  }
  
  public function getMinAge()
  {
    return $this->minAge;
  }
}


class_alias(GooglePrivacyDlpV2DiscoveryVertexDatasetConditions::class, 'Google_Service_DLP_GooglePrivacyDlpV2DiscoveryVertexDatasetConditions');
