<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1OperatorMetadata extends \Google\Collection
{
  protected $collection_key = 'comments';
  
  public $comments;
  
  public $labelVotes;
  
  public $score;
  
  public $totalVotes;

  
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  
  public function getComments()
  {
    return $this->comments;
  }
  
  public function setLabelVotes($labelVotes)
  {
    $this->labelVotes = $labelVotes;
  }
  
  public function getLabelVotes()
  {
    return $this->labelVotes;
  }
  
  public function setScore($score)
  {
    $this->score = $score;
  }
  
  public function getScore()
  {
    return $this->score;
  }
  
  public function setTotalVotes($totalVotes)
  {
    $this->totalVotes = $totalVotes;
  }
  
  public function getTotalVotes()
  {
    return $this->totalVotes;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1OperatorMetadata::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1OperatorMetadata');
