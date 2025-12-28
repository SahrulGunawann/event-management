<?php


namespace Google\Service\Vault;

class CountArtifactsRequest extends \Google\Model
{
  
  public const VIEW_COUNT_RESULT_VIEW_UNSPECIFIED = 'COUNT_RESULT_VIEW_UNSPECIFIED';
  
  public const VIEW_TOTAL_COUNT = 'TOTAL_COUNT';
  
  public const VIEW_ALL = 'ALL';
  protected $queryType = Query::class;
  protected $queryDataType = '';
  
  public $view;

  
  public function setQuery(Query $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setView($view)
  {
    $this->view = $view;
  }
  
  public function getView()
  {
    return $this->view;
  }
}


class_alias(CountArtifactsRequest::class, 'Google_Service_Vault_CountArtifactsRequest');
