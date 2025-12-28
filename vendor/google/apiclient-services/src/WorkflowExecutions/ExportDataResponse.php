<?php


namespace Google\Service\WorkflowExecutions;

class ExportDataResponse extends \Google\Model
{
  
  public $data;

  
  public function setData($data)
  {
    $this->data = $data;
  }
  
  public function getData()
  {
    return $this->data;
  }
}


class_alias(ExportDataResponse::class, 'Google_Service_WorkflowExecutions_ExportDataResponse');
