<?php


namespace Google\Service\Sheets;

class RefreshDataSourceResponse extends \Google\Collection
{
  protected $collection_key = 'statuses';
  protected $statusesType = RefreshDataSourceObjectExecutionStatus::class;
  protected $statusesDataType = 'array';

  
  public function setStatuses($statuses)
  {
    $this->statuses = $statuses;
  }
  
  public function getStatuses()
  {
    return $this->statuses;
  }
}


class_alias(RefreshDataSourceResponse::class, 'Google_Service_Sheets_RefreshDataSourceResponse');
