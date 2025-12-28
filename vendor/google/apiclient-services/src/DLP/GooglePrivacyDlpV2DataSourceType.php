<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataSourceType extends \Google\Model
{
  
  public $dataSource;

  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
}


class_alias(GooglePrivacyDlpV2DataSourceType::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataSourceType');
