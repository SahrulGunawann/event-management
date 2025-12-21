<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfileBigQueryRowSchema extends \Google\Model
{
  protected $columnProfileType = GooglePrivacyDlpV2ColumnDataProfile::class;
  protected $columnProfileDataType = '';
  protected $fileStoreProfileType = GooglePrivacyDlpV2FileStoreDataProfile::class;
  protected $fileStoreProfileDataType = '';
  protected $tableProfileType = GooglePrivacyDlpV2TableDataProfile::class;
  protected $tableProfileDataType = '';

  
  public function setColumnProfile(GooglePrivacyDlpV2ColumnDataProfile $columnProfile)
  {
    $this->columnProfile = $columnProfile;
  }
  
  public function getColumnProfile()
  {
    return $this->columnProfile;
  }
  
  public function setFileStoreProfile(GooglePrivacyDlpV2FileStoreDataProfile $fileStoreProfile)
  {
    $this->fileStoreProfile = $fileStoreProfile;
  }
  
  public function getFileStoreProfile()
  {
    return $this->fileStoreProfile;
  }
  
  public function setTableProfile(GooglePrivacyDlpV2TableDataProfile $tableProfile)
  {
    $this->tableProfile = $tableProfile;
  }
  
  public function getTableProfile()
  {
    return $this->tableProfile;
  }
}


class_alias(GooglePrivacyDlpV2DataProfileBigQueryRowSchema::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfileBigQueryRowSchema');
