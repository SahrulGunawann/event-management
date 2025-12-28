<?php


namespace Google\Service\SQLAdmin;

class InstancesExportRequest extends \Google\Model
{
  protected $exportContextType = ExportContext::class;
  protected $exportContextDataType = '';

  
  public function setExportContext(ExportContext $exportContext)
  {
    $this->exportContext = $exportContext;
  }
  
  public function getExportContext()
  {
    return $this->exportContext;
  }
}


class_alias(InstancesExportRequest::class, 'Google_Service_SQLAdmin_InstancesExportRequest');
