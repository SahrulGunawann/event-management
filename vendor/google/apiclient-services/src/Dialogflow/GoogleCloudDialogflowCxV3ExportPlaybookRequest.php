<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ExportPlaybookRequest extends \Google\Model
{
  
  public const DATA_FORMAT_DATA_FORMAT_UNSPECIFIED = 'DATA_FORMAT_UNSPECIFIED';
  
  public const DATA_FORMAT_BLOB = 'BLOB';
  
  public const DATA_FORMAT_JSON = 'JSON';
  
  public $dataFormat;
  
  public $playbookUri;

  
  public function setDataFormat($dataFormat)
  {
    $this->dataFormat = $dataFormat;
  }
  
  public function getDataFormat()
  {
    return $this->dataFormat;
  }
  
  public function setPlaybookUri($playbookUri)
  {
    $this->playbookUri = $playbookUri;
  }
  
  public function getPlaybookUri()
  {
    return $this->playbookUri;
  }
}


class_alias(GoogleCloudDialogflowCxV3ExportPlaybookRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ExportPlaybookRequest');
