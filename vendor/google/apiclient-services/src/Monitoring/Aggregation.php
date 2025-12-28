<?php


namespace Google\Service\Monitoring;

class Aggregation extends \Google\Collection
{
  
  public const CROSS_SERIES_REDUCER_REDUCE_NONE = 'REDUCE_NONE';
  
  public const CROSS_SERIES_REDUCER_REDUCE_MEAN = 'REDUCE_MEAN';
  
  public const CROSS_SERIES_REDUCER_REDUCE_MIN = 'REDUCE_MIN';
  
  public const CROSS_SERIES_REDUCER_REDUCE_MAX = 'REDUCE_MAX';
  
  public const CROSS_SERIES_REDUCER_REDUCE_SUM = 'REDUCE_SUM';
  
  public const CROSS_SERIES_REDUCER_REDUCE_STDDEV = 'REDUCE_STDDEV';
  
  public const CROSS_SERIES_REDUCER_REDUCE_COUNT = 'REDUCE_COUNT';
  
  public const CROSS_SERIES_REDUCER_REDUCE_COUNT_TRUE = 'REDUCE_COUNT_TRUE';
  
  public const CROSS_SERIES_REDUCER_REDUCE_COUNT_FALSE = 'REDUCE_COUNT_FALSE';
  
  public const CROSS_SERIES_REDUCER_REDUCE_FRACTION_TRUE = 'REDUCE_FRACTION_TRUE';
  
  public const CROSS_SERIES_REDUCER_REDUCE_PERCENTILE_99 = 'REDUCE_PERCENTILE_99';
  
  public const CROSS_SERIES_REDUCER_REDUCE_PERCENTILE_95 = 'REDUCE_PERCENTILE_95';
  
  public const CROSS_SERIES_REDUCER_REDUCE_PERCENTILE_50 = 'REDUCE_PERCENTILE_50';
  
  public const CROSS_SERIES_REDUCER_REDUCE_PERCENTILE_05 = 'REDUCE_PERCENTILE_05';
  
  public const PER_SERIES_ALIGNER_ALIGN_NONE = 'ALIGN_NONE';
  
  public const PER_SERIES_ALIGNER_ALIGN_DELTA = 'ALIGN_DELTA';
  
  public const PER_SERIES_ALIGNER_ALIGN_RATE = 'ALIGN_RATE';
  
  public const PER_SERIES_ALIGNER_ALIGN_INTERPOLATE = 'ALIGN_INTERPOLATE';
  
  public const PER_SERIES_ALIGNER_ALIGN_NEXT_OLDER = 'ALIGN_NEXT_OLDER';
  
  public const PER_SERIES_ALIGNER_ALIGN_MIN = 'ALIGN_MIN';
  
  public const PER_SERIES_ALIGNER_ALIGN_MAX = 'ALIGN_MAX';
  
  public const PER_SERIES_ALIGNER_ALIGN_MEAN = 'ALIGN_MEAN';
  
  public const PER_SERIES_ALIGNER_ALIGN_COUNT = 'ALIGN_COUNT';
  
  public const PER_SERIES_ALIGNER_ALIGN_SUM = 'ALIGN_SUM';
  
  public const PER_SERIES_ALIGNER_ALIGN_STDDEV = 'ALIGN_STDDEV';
  
  public const PER_SERIES_ALIGNER_ALIGN_COUNT_TRUE = 'ALIGN_COUNT_TRUE';
  
  public const PER_SERIES_ALIGNER_ALIGN_COUNT_FALSE = 'ALIGN_COUNT_FALSE';
  
  public const PER_SERIES_ALIGNER_ALIGN_FRACTION_TRUE = 'ALIGN_FRACTION_TRUE';
  
  public const PER_SERIES_ALIGNER_ALIGN_PERCENTILE_99 = 'ALIGN_PERCENTILE_99';
  
  public const PER_SERIES_ALIGNER_ALIGN_PERCENTILE_95 = 'ALIGN_PERCENTILE_95';
  
  public const PER_SERIES_ALIGNER_ALIGN_PERCENTILE_50 = 'ALIGN_PERCENTILE_50';
  
  public const PER_SERIES_ALIGNER_ALIGN_PERCENTILE_05 = 'ALIGN_PERCENTILE_05';
  
  public const PER_SERIES_ALIGNER_ALIGN_PERCENT_CHANGE = 'ALIGN_PERCENT_CHANGE';
  protected $collection_key = 'groupByFields';
  
  public $alignmentPeriod;
  
  public $crossSeriesReducer;
  
  public $groupByFields;
  
  public $perSeriesAligner;

  
  public function setAlignmentPeriod($alignmentPeriod)
  {
    $this->alignmentPeriod = $alignmentPeriod;
  }
  
  public function getAlignmentPeriod()
  {
    return $this->alignmentPeriod;
  }
  
  public function setCrossSeriesReducer($crossSeriesReducer)
  {
    $this->crossSeriesReducer = $crossSeriesReducer;
  }
  
  public function getCrossSeriesReducer()
  {
    return $this->crossSeriesReducer;
  }
  
  public function setGroupByFields($groupByFields)
  {
    $this->groupByFields = $groupByFields;
  }
  
  public function getGroupByFields()
  {
    return $this->groupByFields;
  }
  
  public function setPerSeriesAligner($perSeriesAligner)
  {
    $this->perSeriesAligner = $perSeriesAligner;
  }
  
  public function getPerSeriesAligner()
  {
    return $this->perSeriesAligner;
  }
}


class_alias(Aggregation::class, 'Google_Service_Monitoring_Aggregation');
