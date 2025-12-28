<?php


namespace Google\Service\Sheets;

class DeleteDataSourceRequest extends \Google\Model
{
  
  public $dataSourceId;

  
  public function setDataSourceId($dataSourceId)
  {
    $this->dataSourceId = $dataSourceId;
  }
  
  public function getDataSourceId()
  {
    return $this->dataSourceId;
  }
}


class_alias(DeleteDataSourceRequest::class, 'Google_Service_Sheets_DeleteDataSourceRequest');
