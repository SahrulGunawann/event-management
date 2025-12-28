<?php


namespace Google\Service\Dfareporting;

class ListPopulationClause extends \Google\Collection
{
  protected $collection_key = 'terms';
  protected $termsType = ListPopulationTerm::class;
  protected $termsDataType = 'array';

  
  public function setTerms($terms)
  {
    $this->terms = $terms;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
}


class_alias(ListPopulationClause::class, 'Google_Service_Dfareporting_ListPopulationClause');
