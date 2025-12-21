<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1CreateInstructionRequest extends \Google\Model
{
  protected $instructionType = GoogleCloudDatalabelingV1beta1Instruction::class;
  protected $instructionDataType = '';

  
  public function setInstruction(GoogleCloudDatalabelingV1beta1Instruction $instruction)
  {
    $this->instruction = $instruction;
  }
  
  public function getInstruction()
  {
    return $this->instruction;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1CreateInstructionRequest::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1CreateInstructionRequest');
