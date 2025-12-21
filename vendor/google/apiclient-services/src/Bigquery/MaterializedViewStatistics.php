<?php


namespace Google\Service\Bigquery;

class MaterializedViewStatistics extends \Google\Collection
{
  protected $collection_key = 'materializedView';
  protected $materializedViewType = MaterializedView::class;
  protected $materializedViewDataType = 'array';

  
  public function setMaterializedView($materializedView)
  {
    $this->materializedView = $materializedView;
  }
  
  public function getMaterializedView()
  {
    return $this->materializedView;
  }
}


class_alias(MaterializedViewStatistics::class, 'Google_Service_Bigquery_MaterializedViewStatistics');
