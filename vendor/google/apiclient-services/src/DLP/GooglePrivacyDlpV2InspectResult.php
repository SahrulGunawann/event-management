<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2InspectResult extends \Google\Collection
{
  protected $collection_key = 'findings';
  protected $findingsType = GooglePrivacyDlpV2Finding::class;
  protected $findingsDataType = 'array';
  
  public $findingsTruncated;

  
  public function setFindings($findings)
  {
    $this->findings = $findings;
  }
  
  public function getFindings()
  {
    return $this->findings;
  }
  
  public function setFindingsTruncated($findingsTruncated)
  {
    $this->findingsTruncated = $findingsTruncated;
  }
  
  public function getFindingsTruncated()
  {
    return $this->findingsTruncated;
  }
}


class_alias(GooglePrivacyDlpV2InspectResult::class, 'Google_Service_DLP_GooglePrivacyDlpV2InspectResult');
