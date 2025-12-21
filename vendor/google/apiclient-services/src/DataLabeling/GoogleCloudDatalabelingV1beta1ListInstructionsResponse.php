<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ListInstructionsResponse extends \Google\Collection
{
  protected $collection_key = 'instructions';
  protected $instructionsType = GoogleCloudDatalabelingV1beta1Instruction::class;
  protected $instructionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setInstructions($instructions)
  {
    $this->instructions = $instructions;
  }
  
  public function getInstructions()
  {
    return $this->instructions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ListInstructionsResponse::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ListInstructionsResponse');
