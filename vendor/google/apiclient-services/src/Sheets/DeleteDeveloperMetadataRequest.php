<?php


namespace Google\Service\Sheets;

class DeleteDeveloperMetadataRequest extends \Google\Model
{
  protected $dataFilterType = DataFilter::class;
  protected $dataFilterDataType = '';

  
  public function setDataFilter(DataFilter $dataFilter)
  {
    $this->dataFilter = $dataFilter;
  }
  
  public function getDataFilter()
  {
    return $this->dataFilter;
  }
}


class_alias(DeleteDeveloperMetadataRequest::class, 'Google_Service_Sheets_DeleteDeveloperMetadataRequest');
