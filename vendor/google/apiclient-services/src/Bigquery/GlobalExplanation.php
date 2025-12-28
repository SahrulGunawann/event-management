<?php


namespace Google\Service\Bigquery;

class GlobalExplanation extends \Google\Collection
{
  protected $collection_key = 'explanations';
  
  public $classLabel;
  protected $explanationsType = Explanation::class;
  protected $explanationsDataType = 'array';

  
  public function setClassLabel($classLabel)
  {
    $this->classLabel = $classLabel;
  }
  
  public function getClassLabel()
  {
    return $this->classLabel;
  }
  
  public function setExplanations($explanations)
  {
    $this->explanations = $explanations;
  }
  
  public function getExplanations()
  {
    return $this->explanations;
  }
}


class_alias(GlobalExplanation::class, 'Google_Service_Bigquery_GlobalExplanation');
