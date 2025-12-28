<?php


namespace Google\Service\Looker;

class ExportMetadata extends \Google\Collection
{
  
  public const SOURCE_SOURCE_UNSPECIFIED = 'SOURCE_UNSPECIFIED';
  
  public const SOURCE_LOOKER_CORE = 'LOOKER_CORE';
  
  public const SOURCE_LOOKER_ORIGINAL = 'LOOKER_ORIGINAL';
  protected $collection_key = 'filePaths';
  protected $exportEncryptionKeyType = ExportMetadataEncryptionKey::class;
  protected $exportEncryptionKeyDataType = '';
  
  public $filePaths;
  
  public $lookerEncryptionKey;
  
  public $lookerInstance;
  
  public $lookerPlatformEdition;
  
  public $lookerVersion;
  
  public $source;

  
  public function setExportEncryptionKey(ExportMetadataEncryptionKey $exportEncryptionKey)
  {
    $this->exportEncryptionKey = $exportEncryptionKey;
  }
  
  public function getExportEncryptionKey()
  {
    return $this->exportEncryptionKey;
  }
  
  public function setFilePaths($filePaths)
  {
    $this->filePaths = $filePaths;
  }
  
  public function getFilePaths()
  {
    return $this->filePaths;
  }
  
  public function setLookerEncryptionKey($lookerEncryptionKey)
  {
    $this->lookerEncryptionKey = $lookerEncryptionKey;
  }
  
  public function getLookerEncryptionKey()
  {
    return $this->lookerEncryptionKey;
  }
  
  public function setLookerInstance($lookerInstance)
  {
    $this->lookerInstance = $lookerInstance;
  }
  
  public function getLookerInstance()
  {
    return $this->lookerInstance;
  }
  
  public function setLookerPlatformEdition($lookerPlatformEdition)
  {
    $this->lookerPlatformEdition = $lookerPlatformEdition;
  }
  
  public function getLookerPlatformEdition()
  {
    return $this->lookerPlatformEdition;
  }
  
  public function setLookerVersion($lookerVersion)
  {
    $this->lookerVersion = $lookerVersion;
  }
  
  public function getLookerVersion()
  {
    return $this->lookerVersion;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
}


class_alias(ExportMetadata::class, 'Google_Service_Looker_ExportMetadata');
