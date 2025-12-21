<?php


namespace Google\Service\Translate;

class ExportDataRequest extends \Google\Model
{
  protected $outputConfigType = DatasetOutputConfig::class;
  protected $outputConfigDataType = '';

  
  public function setOutputConfig(DatasetOutputConfig $outputConfig)
  {
    $this->outputConfig = $outputConfig;
  }
  
  public function getOutputConfig()
  {
    return $this->outputConfig;
  }
}


class_alias(ExportDataRequest::class, 'Google_Service_Translate_ExportDataRequest');
