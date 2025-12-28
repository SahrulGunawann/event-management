<?php


namespace Google\Service\CloudAsset;

class AnalyzeMoveResponse extends \Google\Collection
{
  protected $collection_key = 'moveAnalysis';
  protected $moveAnalysisType = MoveAnalysis::class;
  protected $moveAnalysisDataType = 'array';

  
  public function setMoveAnalysis($moveAnalysis)
  {
    $this->moveAnalysis = $moveAnalysis;
  }
  
  public function getMoveAnalysis()
  {
    return $this->moveAnalysis;
  }
}


class_alias(AnalyzeMoveResponse::class, 'Google_Service_CloudAsset_AnalyzeMoveResponse');
