<?php


namespace Google\Service\SQLAdmin;

class InstancesImportRequest extends \Google\Model
{
  protected $importContextType = ImportContext::class;
  protected $importContextDataType = '';

  
  public function setImportContext(ImportContext $importContext)
  {
    $this->importContext = $importContext;
  }
  
  public function getImportContext()
  {
    return $this->importContext;
  }
}


class_alias(InstancesImportRequest::class, 'Google_Service_SQLAdmin_InstancesImportRequest');
