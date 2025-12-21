<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Export extends \Google\Model
{
  protected $profileTableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $profileTableDataType = '';
  protected $sampleFindingsTableType = GooglePrivacyDlpV2BigQueryTable::class;
  protected $sampleFindingsTableDataType = '';

  
  public function setProfileTable(GooglePrivacyDlpV2BigQueryTable $profileTable)
  {
    $this->profileTable = $profileTable;
  }
  
  public function getProfileTable()
  {
    return $this->profileTable;
  }
  
  public function setSampleFindingsTable(GooglePrivacyDlpV2BigQueryTable $sampleFindingsTable)
  {
    $this->sampleFindingsTable = $sampleFindingsTable;
  }
  
  public function getSampleFindingsTable()
  {
    return $this->sampleFindingsTable;
  }
}


class_alias(GooglePrivacyDlpV2Export::class, 'Google_Service_DLP_GooglePrivacyDlpV2Export');
