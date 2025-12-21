<?php


namespace Google\Service\Bigquery;

class HparamSearchSpaces extends \Google\Model
{
  protected $activationFnType = StringHparamSearchSpace::class;
  protected $activationFnDataType = '';
  protected $batchSizeType = IntHparamSearchSpace::class;
  protected $batchSizeDataType = '';
  protected $boosterTypeType = StringHparamSearchSpace::class;
  protected $boosterTypeDataType = '';
  protected $colsampleBylevelType = DoubleHparamSearchSpace::class;
  protected $colsampleBylevelDataType = '';
  protected $colsampleBynodeType = DoubleHparamSearchSpace::class;
  protected $colsampleBynodeDataType = '';
  protected $colsampleBytreeType = DoubleHparamSearchSpace::class;
  protected $colsampleBytreeDataType = '';
  protected $dartNormalizeTypeType = StringHparamSearchSpace::class;
  protected $dartNormalizeTypeDataType = '';
  protected $dropoutType = DoubleHparamSearchSpace::class;
  protected $dropoutDataType = '';
  protected $hiddenUnitsType = IntArrayHparamSearchSpace::class;
  protected $hiddenUnitsDataType = '';
  protected $l1RegType = DoubleHparamSearchSpace::class;
  protected $l1RegDataType = '';
  protected $l2RegType = DoubleHparamSearchSpace::class;
  protected $l2RegDataType = '';
  protected $learnRateType = DoubleHparamSearchSpace::class;
  protected $learnRateDataType = '';
  protected $maxTreeDepthType = IntHparamSearchSpace::class;
  protected $maxTreeDepthDataType = '';
  protected $minSplitLossType = DoubleHparamSearchSpace::class;
  protected $minSplitLossDataType = '';
  protected $minTreeChildWeightType = IntHparamSearchSpace::class;
  protected $minTreeChildWeightDataType = '';
  protected $numClustersType = IntHparamSearchSpace::class;
  protected $numClustersDataType = '';
  protected $numFactorsType = IntHparamSearchSpace::class;
  protected $numFactorsDataType = '';
  protected $numParallelTreeType = IntHparamSearchSpace::class;
  protected $numParallelTreeDataType = '';
  protected $optimizerType = StringHparamSearchSpace::class;
  protected $optimizerDataType = '';
  protected $subsampleType = DoubleHparamSearchSpace::class;
  protected $subsampleDataType = '';
  protected $treeMethodType = StringHparamSearchSpace::class;
  protected $treeMethodDataType = '';
  protected $walsAlphaType = DoubleHparamSearchSpace::class;
  protected $walsAlphaDataType = '';

  
  public function setActivationFn(StringHparamSearchSpace $activationFn)
  {
    $this->activationFn = $activationFn;
  }
  
  public function getActivationFn()
  {
    return $this->activationFn;
  }
  
  public function setBatchSize(IntHparamSearchSpace $batchSize)
  {
    $this->batchSize = $batchSize;
  }
  
  public function getBatchSize()
  {
    return $this->batchSize;
  }
  
  public function setBoosterType(StringHparamSearchSpace $boosterType)
  {
    $this->boosterType = $boosterType;
  }
  
  public function getBoosterType()
  {
    return $this->boosterType;
  }
  
  public function setColsampleBylevel(DoubleHparamSearchSpace $colsampleBylevel)
  {
    $this->colsampleBylevel = $colsampleBylevel;
  }
  
  public function getColsampleBylevel()
  {
    return $this->colsampleBylevel;
  }
  
  public function setColsampleBynode(DoubleHparamSearchSpace $colsampleBynode)
  {
    $this->colsampleBynode = $colsampleBynode;
  }
  
  public function getColsampleBynode()
  {
    return $this->colsampleBynode;
  }
  
  public function setColsampleBytree(DoubleHparamSearchSpace $colsampleBytree)
  {
    $this->colsampleBytree = $colsampleBytree;
  }
  
  public function getColsampleBytree()
  {
    return $this->colsampleBytree;
  }
  
  public function setDartNormalizeType(StringHparamSearchSpace $dartNormalizeType)
  {
    $this->dartNormalizeType = $dartNormalizeType;
  }
  
  public function getDartNormalizeType()
  {
    return $this->dartNormalizeType;
  }
  
  public function setDropout(DoubleHparamSearchSpace $dropout)
  {
    $this->dropout = $dropout;
  }
  
  public function getDropout()
  {
    return $this->dropout;
  }
  
  public function setHiddenUnits(IntArrayHparamSearchSpace $hiddenUnits)
  {
    $this->hiddenUnits = $hiddenUnits;
  }
  
  public function getHiddenUnits()
  {
    return $this->hiddenUnits;
  }
  
  public function setL1Reg(DoubleHparamSearchSpace $l1Reg)
  {
    $this->l1Reg = $l1Reg;
  }
  
  public function getL1Reg()
  {
    return $this->l1Reg;
  }
  
  public function setL2Reg(DoubleHparamSearchSpace $l2Reg)
  {
    $this->l2Reg = $l2Reg;
  }
  
  public function getL2Reg()
  {
    return $this->l2Reg;
  }
  
  public function setLearnRate(DoubleHparamSearchSpace $learnRate)
  {
    $this->learnRate = $learnRate;
  }
  
  public function getLearnRate()
  {
    return $this->learnRate;
  }
  
  public function setMaxTreeDepth(IntHparamSearchSpace $maxTreeDepth)
  {
    $this->maxTreeDepth = $maxTreeDepth;
  }
  
  public function getMaxTreeDepth()
  {
    return $this->maxTreeDepth;
  }
  
  public function setMinSplitLoss(DoubleHparamSearchSpace $minSplitLoss)
  {
    $this->minSplitLoss = $minSplitLoss;
  }
  
  public function getMinSplitLoss()
  {
    return $this->minSplitLoss;
  }
  
  public function setMinTreeChildWeight(IntHparamSearchSpace $minTreeChildWeight)
  {
    $this->minTreeChildWeight = $minTreeChildWeight;
  }
  
  public function getMinTreeChildWeight()
  {
    return $this->minTreeChildWeight;
  }
  
  public function setNumClusters(IntHparamSearchSpace $numClusters)
  {
    $this->numClusters = $numClusters;
  }
  
  public function getNumClusters()
  {
    return $this->numClusters;
  }
  
  public function setNumFactors(IntHparamSearchSpace $numFactors)
  {
    $this->numFactors = $numFactors;
  }
  
  public function getNumFactors()
  {
    return $this->numFactors;
  }
  
  public function setNumParallelTree(IntHparamSearchSpace $numParallelTree)
  {
    $this->numParallelTree = $numParallelTree;
  }
  
  public function getNumParallelTree()
  {
    return $this->numParallelTree;
  }
  
  public function setOptimizer(StringHparamSearchSpace $optimizer)
  {
    $this->optimizer = $optimizer;
  }
  
  public function getOptimizer()
  {
    return $this->optimizer;
  }
  
  public function setSubsample(DoubleHparamSearchSpace $subsample)
  {
    $this->subsample = $subsample;
  }
  
  public function getSubsample()
  {
    return $this->subsample;
  }
  
  public function setTreeMethod(StringHparamSearchSpace $treeMethod)
  {
    $this->treeMethod = $treeMethod;
  }
  
  public function getTreeMethod()
  {
    return $this->treeMethod;
  }
  
  public function setWalsAlpha(DoubleHparamSearchSpace $walsAlpha)
  {
    $this->walsAlpha = $walsAlpha;
  }
  
  public function getWalsAlpha()
  {
    return $this->walsAlpha;
  }
}


class_alias(HparamSearchSpaces::class, 'Google_Service_Bigquery_HparamSearchSpaces');
