<?php


namespace Google\Service\Dataflow;

class CounterUpdate extends \Google\Model
{
  
  public $boolean;
  protected $boundedTrieType = BoundedTrie::class;
  protected $boundedTrieDataType = '';
  
  public $cumulative;
  protected $distributionType = DistributionUpdate::class;
  protected $distributionDataType = '';
  
  public $floatingPoint;
  protected $floatingPointListType = FloatingPointList::class;
  protected $floatingPointListDataType = '';
  protected $floatingPointMeanType = FloatingPointMean::class;
  protected $floatingPointMeanDataType = '';
  protected $integerType = SplitInt64::class;
  protected $integerDataType = '';
  protected $integerGaugeType = IntegerGauge::class;
  protected $integerGaugeDataType = '';
  protected $integerListType = IntegerList::class;
  protected $integerListDataType = '';
  protected $integerMeanType = IntegerMean::class;
  protected $integerMeanDataType = '';
  
  public $internal;
  protected $nameAndKindType = NameAndKind::class;
  protected $nameAndKindDataType = '';
  
  public $shortId;
  protected $stringListType = StringList::class;
  protected $stringListDataType = '';
  protected $structuredNameAndMetadataType = CounterStructuredNameAndMetadata::class;
  protected $structuredNameAndMetadataDataType = '';

  
  public function setBoolean($boolean)
  {
    $this->boolean = $boolean;
  }
  
  public function getBoolean()
  {
    return $this->boolean;
  }
  
  public function setBoundedTrie(BoundedTrie $boundedTrie)
  {
    $this->boundedTrie = $boundedTrie;
  }
  
  public function getBoundedTrie()
  {
    return $this->boundedTrie;
  }
  
  public function setCumulative($cumulative)
  {
    $this->cumulative = $cumulative;
  }
  
  public function getCumulative()
  {
    return $this->cumulative;
  }
  
  public function setDistribution(DistributionUpdate $distribution)
  {
    $this->distribution = $distribution;
  }
  
  public function getDistribution()
  {
    return $this->distribution;
  }
  public function setFloatingPoint($floatingPoint)
  {
    $this->floatingPoint = $floatingPoint;
  }
  public function getFloatingPoint()
  {
    return $this->floatingPoint;
  }
  
  public function setFloatingPointList(FloatingPointList $floatingPointList)
  {
    $this->floatingPointList = $floatingPointList;
  }
  
  public function getFloatingPointList()
  {
    return $this->floatingPointList;
  }
  
  public function setFloatingPointMean(FloatingPointMean $floatingPointMean)
  {
    $this->floatingPointMean = $floatingPointMean;
  }
  
  public function getFloatingPointMean()
  {
    return $this->floatingPointMean;
  }
  
  public function setInteger(SplitInt64 $integer)
  {
    $this->integer = $integer;
  }
  
  public function getInteger()
  {
    return $this->integer;
  }
  
  public function setIntegerGauge(IntegerGauge $integerGauge)
  {
    $this->integerGauge = $integerGauge;
  }
  
  public function getIntegerGauge()
  {
    return $this->integerGauge;
  }
  
  public function setIntegerList(IntegerList $integerList)
  {
    $this->integerList = $integerList;
  }
  
  public function getIntegerList()
  {
    return $this->integerList;
  }
  
  public function setIntegerMean(IntegerMean $integerMean)
  {
    $this->integerMean = $integerMean;
  }
  
  public function getIntegerMean()
  {
    return $this->integerMean;
  }
  
  public function setInternal($internal)
  {
    $this->internal = $internal;
  }
  
  public function getInternal()
  {
    return $this->internal;
  }
  
  public function setNameAndKind(NameAndKind $nameAndKind)
  {
    $this->nameAndKind = $nameAndKind;
  }
  
  public function getNameAndKind()
  {
    return $this->nameAndKind;
  }
  
  public function setShortId($shortId)
  {
    $this->shortId = $shortId;
  }
  
  public function getShortId()
  {
    return $this->shortId;
  }
  
  public function setStringList(StringList $stringList)
  {
    $this->stringList = $stringList;
  }
  
  public function getStringList()
  {
    return $this->stringList;
  }
  
  public function setStructuredNameAndMetadata(CounterStructuredNameAndMetadata $structuredNameAndMetadata)
  {
    $this->structuredNameAndMetadata = $structuredNameAndMetadata;
  }
  
  public function getStructuredNameAndMetadata()
  {
    return $this->structuredNameAndMetadata;
  }
}


class_alias(CounterUpdate::class, 'Google_Service_Dataflow_CounterUpdate');
