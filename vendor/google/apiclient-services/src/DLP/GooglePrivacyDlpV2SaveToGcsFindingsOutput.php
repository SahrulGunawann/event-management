<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2SaveToGcsFindingsOutput extends \Google\Collection
{
  protected $collection_key = 'findings';
  protected $findingsType = GooglePrivacyDlpV2Finding::class;
  protected $findingsDataType = 'array';

  
  public function setFindings($findings)
  {
    $this->findings = $findings;
  }
  
  public function getFindings()
  {
    return $this->findings;
  }
}


class_alias(GooglePrivacyDlpV2SaveToGcsFindingsOutput::class, 'Google_Service_DLP_GooglePrivacyDlpV2SaveToGcsFindingsOutput');
