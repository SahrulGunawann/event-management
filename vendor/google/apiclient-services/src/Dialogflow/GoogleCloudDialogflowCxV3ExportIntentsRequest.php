<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExportIntentsRequest extends \Google\Collection
{
  
  public const DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_BLOB = 'BLOB';
  
  public const DATA_FORMAT_JSON = 'JSON';
  
  public const DATA_FORMAT_CSV = 'CSV';
  protected $collection_key = 'intents';
  
  public $dataFormat;
  
  public $intents;
  
  public $intentsContentInline;
  
  public $intentsUri;

  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setIntents($intents)
  {
    $this->intents = $intents;
  }
  
  public function getIntents()
  {
    return $this->intents;
  }
  
  public function setIntentsContentInline($intentsContentInline)
  {
    $this->intentsContentInline = $intentsContentInline;
  }
  
  public function getIntentsContentInline()
  {
    return $this->intentsContentInline;
  }
  
  public function setIntentsUri($intentsUri)
  {
    $this->intentsUri = $intentsUri;
  }
  
  public function getIntentsUri()
  {
    return $this->intentsUri;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExportIntentsRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExportIntentsRequest');
