<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTablesPreprocessResponse extends \Google\Model
{
  protected $tablesDatasetMetadataType = XPSTablesDatasetMetadata::class;
  protected $tablesDatasetMetadataDataType = '';

  
  public function setTablesDatasetMetadata(XPSTablesDatasetMetadata $tablesDatasetMetadata)
  {
    $this->tablesDatasetMetadata = $tablesDatasetMetadata;
  }
  
  public function getTablesDatasetMetadata()
  {
    return $this->tablesDatasetMetadata;
  }
}


class_alias(XPSTablesPreprocessResponse::class, 'Google_Service_CloudNaturalLanguage_XPSTablesPreprocessResponse');
