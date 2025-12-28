<?php


namespace Google\Service\Config;

class ExportPreviewResultResponse extends \Google\Model
{
  protected $resultType = PreviewResult::class;
  protected $resultDataType = '';

  
  public function setResult(PreviewResult $result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(ExportPreviewResultResponse::class, 'Google_Service_Config_ExportPreviewResultResponse');
