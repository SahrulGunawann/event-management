<?php


namespace Google\Service\MigrationCenterAPI;

class NfsExport extends \Google\Collection
{
  protected $collection_key = 'hosts';
  
  public $exportDirectory;
  
  public $hosts;

  
  public function setExportDirectory($exportDirectory)
  {
    $this->exportDirectory = $exportDirectory;
  }
  
  public function getExportDirectory()
  {
    return $this->exportDirectory;
  }
  
  public function setHosts($hosts)
  {
    $this->hosts = $hosts;
  }
  
  public function getHosts()
  {
    return $this->hosts;
  }
}


class_alias(NfsExport::class, 'Google_Service_MigrationCenterAPI_NfsExport');
