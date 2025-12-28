<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSExportModelOutputConfig extends \Google\Model
{
  protected $coreMlFormatType = XPSCoreMlFormat::class;
  protected $coreMlFormatDataType = '';
  protected $dockerFormatType = XPSDockerFormat::class;
  protected $dockerFormatDataType = '';
  protected $edgeTpuTfLiteFormatType = XPSEdgeTpuTfLiteFormat::class;
  protected $edgeTpuTfLiteFormatDataType = '';
  
  public $exportFirebaseAuxiliaryInfo;
  
  public $outputGcrUri;
  
  public $outputGcsUri;
  protected $tfJsFormatType = XPSTfJsFormat::class;
  protected $tfJsFormatDataType = '';
  protected $tfLiteFormatType = XPSTfLiteFormat::class;
  protected $tfLiteFormatDataType = '';
  protected $tfSavedModelFormatType = XPSTfSavedModelFormat::class;
  protected $tfSavedModelFormatDataType = '';

  
  public function setCoreMlFormat(XPSCoreMlFormat $coreMlFormat)
  {
    $this->coreMlFormat = $coreMlFormat;
  }
  
  public function getCoreMlFormat()
  {
    return $this->coreMlFormat;
  }
  
  public function setDockerFormat(XPSDockerFormat $dockerFormat)
  {
    $this->dockerFormat = $dockerFormat;
  }
  
  public function getDockerFormat()
  {
    return $this->dockerFormat;
  }
  
  public function setEdgeTpuTfLiteFormat(XPSEdgeTpuTfLiteFormat $edgeTpuTfLiteFormat)
  {
    $this->edgeTpuTfLiteFormat = $edgeTpuTfLiteFormat;
  }
  
  public function getEdgeTpuTfLiteFormat()
  {
    return $this->edgeTpuTfLiteFormat;
  }
  
  public function setExportFirebaseAuxiliaryInfo($exportFirebaseAuxiliaryInfo)
  {
    $this->exportFirebaseAuxiliaryInfo = $exportFirebaseAuxiliaryInfo;
  }
  
  public function getExportFirebaseAuxiliaryInfo()
  {
    return $this->exportFirebaseAuxiliaryInfo;
  }
  
  public function setOutputGcrUri($outputGcrUri)
  {
    $this->outputGcrUri = $outputGcrUri;
  }
  
  public function getOutputGcrUri()
  {
    return $this->outputGcrUri;
  }
  
  public function setOutputGcsUri($outputGcsUri)
  {
    $this->outputGcsUri = $outputGcsUri;
  }
  
  public function getOutputGcsUri()
  {
    return $this->outputGcsUri;
  }
  
  public function setTfJsFormat(XPSTfJsFormat $tfJsFormat)
  {
    $this->tfJsFormat = $tfJsFormat;
  }
  
  public function getTfJsFormat()
  {
    return $this->tfJsFormat;
  }
  
  public function setTfLiteFormat(XPSTfLiteFormat $tfLiteFormat)
  {
    $this->tfLiteFormat = $tfLiteFormat;
  }
  
  public function getTfLiteFormat()
  {
    return $this->tfLiteFormat;
  }
  
  public function setTfSavedModelFormat(XPSTfSavedModelFormat $tfSavedModelFormat)
  {
    $this->tfSavedModelFormat = $tfSavedModelFormat;
  }
  
  public function getTfSavedModelFormat()
  {
    return $this->tfSavedModelFormat;
  }
}


class_alias(XPSExportModelOutputConfig::class, 'Google_Service_CloudNaturalLanguage_XPSExportModelOutputConfig');
