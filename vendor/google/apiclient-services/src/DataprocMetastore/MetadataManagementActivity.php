<?php


namespace Google\Service\DataprocMetastore;

class MetadataManagementActivity extends \Google\Collection
{
  protected $collection_key = 'restores';
  protected $metadataExportsType = MetadataExport::class;
  protected $metadataExportsDataType = 'array';
  protected $restoresType = Restore::class;
  protected $restoresDataType = 'array';

  
  public function setMetadataExports($metadataExports)
  {
    $this->metadataExports = $metadataExports;
  }
  
  public function getMetadataExports()
  {
    return $this->metadataExports;
  }
  
  public function setRestores($restores)
  {
    $this->restores = $restores;
  }
  
  public function getRestores()
  {
    return $this->restores;
  }
}


class_alias(MetadataManagementActivity::class, 'Google_Service_DataprocMetastore_MetadataManagementActivity');
