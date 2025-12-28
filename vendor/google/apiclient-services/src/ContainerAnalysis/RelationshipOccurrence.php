<?php


namespace Google\Service\ContainerAnalysis;

class RelationshipOccurrence extends \Google\Model
{
  public $comment;
  public $source;
  public $target;
  public $type;

  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  public function getComment()
  {
    return $this->comment;
  }
  public function setSource($source)
  {
    $this->source = $source;
  }
  public function getSource()
  {
    return $this->source;
  }
  public function setTarget($target)
  {
    $this->target = $target;
  }
  public function getTarget()
  {
    return $this->target;
  }
  public function setType($type)
  {
    $this->type = $type;
  }
  public function getType()
  {
    return $this->type;
  }
}


class_alias(RelationshipOccurrence::class, 'Google_Service_ContainerAnalysis_RelationshipOccurrence');
