<?php


namespace Google\Service\ToolResults;

class BasicPerfSampleSeries extends \Google\Model
{
  public const PERF_METRIC_TYPE_perfMetricTypeUnspecified = 'perfMetricTypeUnspecified';
  public const PERF_METRIC_TYPE_memory = 'memory';
  public const PERF_METRIC_TYPE_cpu = 'cpu';
  public const PERF_METRIC_TYPE_network = 'network';
  public const PERF_METRIC_TYPE_graphics = 'graphics';
  public const PERF_UNIT_perfUnitUnspecified = 'perfUnitUnspecified';
  public const PERF_UNIT_kibibyte = 'kibibyte';
  public const PERF_UNIT_percent = 'percent';
  public const PERF_UNIT_bytesPerSecond = 'bytesPerSecond';
  public const PERF_UNIT_framesPerSecond = 'framesPerSecond';
  public const PERF_UNIT_byte = 'byte';
  public const SAMPLE_SERIES_LABEL_sampleSeriesTypeUnspecified = 'sampleSeriesTypeUnspecified';
  
  public const SAMPLE_SERIES_LABEL_memoryRssPrivate = 'memoryRssPrivate';
  public const SAMPLE_SERIES_LABEL_memoryRssShared = 'memoryRssShared';
  public const SAMPLE_SERIES_LABEL_memoryRssTotal = 'memoryRssTotal';
  public const SAMPLE_SERIES_LABEL_memoryTotal = 'memoryTotal';
  
  public const SAMPLE_SERIES_LABEL_cpuUser = 'cpuUser';
  public const SAMPLE_SERIES_LABEL_cpuKernel = 'cpuKernel';
  public const SAMPLE_SERIES_LABEL_cpuTotal = 'cpuTotal';
  
  public const SAMPLE_SERIES_LABEL_ntBytesTransferred = 'ntBytesTransferred';
  public const SAMPLE_SERIES_LABEL_ntBytesReceived = 'ntBytesReceived';
  public const SAMPLE_SERIES_LABEL_networkSent = 'networkSent';
  public const SAMPLE_SERIES_LABEL_networkReceived = 'networkReceived';
  
  public const SAMPLE_SERIES_LABEL_graphicsFrameRate = 'graphicsFrameRate';
  
  public $perfMetricType;
  
  public $perfUnit;
  
  public $sampleSeriesLabel;

  
  public function setPerfMetricType($perfMetricType)
  {
    $this->perfMetricType = $perfMetricType;
  }
  
  public function getPerfMetricType()
  {
    return $this->perfMetricType;
  }
  
  public function setPerfUnit($perfUnit)
  {
    $this->perfUnit = $perfUnit;
  }
  
  public function getPerfUnit()
  {
    return $this->perfUnit;
  }
  
  public function setSampleSeriesLabel($sampleSeriesLabel)
  {
    $this->sampleSeriesLabel = $sampleSeriesLabel;
  }
  
  public function getSampleSeriesLabel()
  {
    return $this->sampleSeriesLabel;
  }
}


class_alias(BasicPerfSampleSeries::class, 'Google_Service_ToolResults_BasicPerfSampleSeries');
