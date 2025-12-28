<?php


namespace Google\Service\SemanticTile;

class Relation extends \Google\Model
{
  public $relatedFeatureIndex;
  public $relationType;

  public function setRelatedFeatureIndex($relatedFeatureIndex)
  {
    $this->relatedFeatureIndex = $relatedFeatureIndex;
  }
  public function getRelatedFeatureIndex()
  {
    return $this->relatedFeatureIndex;
  }
  public function setRelationType($relationType)
  {
    $this->relationType = $relationType;
  }
  public function getRelationType()
  {
    return $this->relationType;
  }
}


class_alias(Relation::class, 'Google_Service_SemanticTile_Relation');
