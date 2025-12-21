<?php


namespace Google\Service\WorkspaceEvents;

class DataPart extends \Google\Model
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


class_alias(DataPart::class, 'Google_Service_WorkspaceEvents_DataPart');
