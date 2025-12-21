<?php


namespace Google\Service\Bigquery;

class TrainingOptions extends \Google\Collection
{
  
  public const BOOSTER_TYPE_BOOSTER_TYPE_UNSPECIFIED = 'BOOSTER_TYPE_UNSPECIFIED';
  
  public const BOOSTER_TYPE_GBTREE = 'GBTREE';
  
  public const BOOSTER_TYPE_DART = 'DART';
  
  public const CATEGORY_ENCODING_METHOD_ENCODING_METHOD_UNSPECIFIED = 'ENCODING_METHOD_UNSPECIFIED';
  
  public const CATEGORY_ENCODING_METHOD_ONE_HOT_ENCODING = 'ONE_HOT_ENCODING';
  
  public const CATEGORY_ENCODING_METHOD_LABEL_ENCODING = 'LABEL_ENCODING';
  
  public const CATEGORY_ENCODING_METHOD_DUMMY_ENCODING = 'DUMMY_ENCODING';
  
  public const COLOR_SPACE_COLOR_SPACE_UNSPECIFIED = 'COLOR_SPACE_UNSPECIFIED';
  
  public const COLOR_SPACE_RGB = 'RGB';
  
  public const COLOR_SPACE_HSV = 'HSV';
  
  public const COLOR_SPACE_YIQ = 'YIQ';
  
  public const COLOR_SPACE_YUV = 'YUV';
  
  public const COLOR_SPACE_GRAYSCALE = 'GRAYSCALE';
  
  public const DART_NORMALIZE_TYPE_DART_NORMALIZE_TYPE_UNSPECIFIED = 'DART_NORMALIZE_TYPE_UNSPECIFIED';
  
  public const DART_NORMALIZE_TYPE_TREE = 'TREE';
  
  public const DART_NORMALIZE_TYPE_FOREST = 'FOREST';
  
  public const DATA_FREQUENCY_DATA_FREQUENCY_UNSPECIFIED = 'DATA_FREQUENCY_UNSPECIFIED';
  
  public const DATA_FREQUENCY_AUTO_FREQUENCY = 'AUTO_FREQUENCY';
  
  public const DATA_FREQUENCY_YEARLY = 'YEARLY';
  
  public const DATA_FREQUENCY_QUARTERLY = 'QUARTERLY';
  
  public const DATA_FREQUENCY_MONTHLY = 'MONTHLY';
  
  public const DATA_FREQUENCY_WEEKLY = 'WEEKLY';
  
  public const DATA_FREQUENCY_DAILY = 'DAILY';
  
  public const DATA_FREQUENCY_HOURLY = 'HOURLY';
  
  public const DATA_FREQUENCY_PER_MINUTE = 'PER_MINUTE';
  
  public const DATA_SPLIT_METHOD_DATA_SPLIT_METHOD_UNSPECIFIED = 'DATA_SPLIT_METHOD_UNSPECIFIED';
  
  public const DATA_SPLIT_METHOD_RANDOM = 'RANDOM';
  
  public const DATA_SPLIT_METHOD_CUSTOM = 'CUSTOM';
  
  public const DATA_SPLIT_METHOD_SEQUENTIAL = 'SEQUENTIAL';
  
  public const DATA_SPLIT_METHOD_NO_SPLIT = 'NO_SPLIT';
  
  public const DATA_SPLIT_METHOD_AUTO_SPLIT = 'AUTO_SPLIT';
  
  public const DISTANCE_TYPE_DISTANCE_TYPE_UNSPECIFIED = 'DISTANCE_TYPE_UNSPECIFIED';
  
  public const DISTANCE_TYPE_EUCLIDEAN = 'EUCLIDEAN';
  
  public const DISTANCE_TYPE_COSINE = 'COSINE';
  
  public const FEEDBACK_TYPE_FEEDBACK_TYPE_UNSPECIFIED = 'FEEDBACK_TYPE_UNSPECIFIED';
  
  public const FEEDBACK_TYPE_IMPLICIT = 'IMPLICIT';
  
  public const FEEDBACK_TYPE_EXPLICIT = 'EXPLICIT';
  
  public const HOLIDAY_REGION_HOLIDAY_REGION_UNSPECIFIED = 'HOLIDAY_REGION_UNSPECIFIED';
  
  public const HOLIDAY_REGION_GLOBAL = 'GLOBAL';
  
  public const HOLIDAY_REGION_NA = 'NA';
  
  public const HOLIDAY_REGION_JAPAC = 'JAPAC';
  
  public const HOLIDAY_REGION_EMEA = 'EMEA';
  
  public const HOLIDAY_REGION_LAC = 'LAC';
  
  public const HOLIDAY_REGION_AE = 'AE';
  
  public const HOLIDAY_REGION_AR = 'AR';
  
  public const HOLIDAY_REGION_AT = 'AT';
  
  public const HOLIDAY_REGION_AU = 'AU';
  
  public const HOLIDAY_REGION_BE = 'BE';
  
  public const HOLIDAY_REGION_BR = 'BR';
  
  public const HOLIDAY_REGION_CA = 'CA';
  
  public const HOLIDAY_REGION_CH = 'CH';
  
  public const HOLIDAY_REGION_CL = 'CL';
  
  public const HOLIDAY_REGION_CN = 'CN';
  
  public const HOLIDAY_REGION_CO = 'CO';
  
  public const HOLIDAY_REGION_CS = 'CS';
  
  public const HOLIDAY_REGION_CZ = 'CZ';
  
  public const HOLIDAY_REGION_DE = 'DE';
  
  public const HOLIDAY_REGION_DK = 'DK';
  
  public const HOLIDAY_REGION_DZ = 'DZ';
  
  public const HOLIDAY_REGION_EC = 'EC';
  
  public const HOLIDAY_REGION_EE = 'EE';
  
  public const HOLIDAY_REGION_EG = 'EG';
  
  public const HOLIDAY_REGION_ES = 'ES';
  
  public const HOLIDAY_REGION_FI = 'FI';
  
  public const HOLIDAY_REGION_FR = 'FR';
  
  public const HOLIDAY_REGION_GB = 'GB';
  
  public const HOLIDAY_REGION_GR = 'GR';
  
  public const HOLIDAY_REGION_HK = 'HK';
  
  public const HOLIDAY_REGION_HU = 'HU';
  
  public const HOLIDAY_REGION_ID = 'ID';
  
  public const HOLIDAY_REGION_IE = 'IE';
  
  public const HOLIDAY_REGION_IL = 'IL';
  
  public const HOLIDAY_REGION_IN = 'IN';
  
  public const HOLIDAY_REGION_IR = 'IR';
  
  public const HOLIDAY_REGION_IT = 'IT';
  
  public const HOLIDAY_REGION_JP = 'JP';
  
  public const HOLIDAY_REGION_KR = 'KR';
  
  public const HOLIDAY_REGION_LV = 'LV';
  
  public const HOLIDAY_REGION_MA = 'MA';
  
  public const HOLIDAY_REGION_MX = 'MX';
  
  public const HOLIDAY_REGION_MY = 'MY';
  
  public const HOLIDAY_REGION_NG = 'NG';
  
  public const HOLIDAY_REGION_NL = 'NL';
  
  public const HOLIDAY_REGION_NO = 'NO';
  
  public const HOLIDAY_REGION_NZ = 'NZ';
  
  public const HOLIDAY_REGION_PE = 'PE';
  
  public const HOLIDAY_REGION_PH = 'PH';
  
  public const HOLIDAY_REGION_PK = 'PK';
  
  public const HOLIDAY_REGION_PL = 'PL';
  
  public const HOLIDAY_REGION_PT = 'PT';
  
  public const HOLIDAY_REGION_RO = 'RO';
  
  public const HOLIDAY_REGION_RS = 'RS';
  
  public const HOLIDAY_REGION_RU = 'RU';
  
  public const HOLIDAY_REGION_SA = 'SA';
  
  public const HOLIDAY_REGION_SE = 'SE';
  
  public const HOLIDAY_REGION_SG = 'SG';
  
  public const HOLIDAY_REGION_SI = 'SI';
  
  public const HOLIDAY_REGION_SK = 'SK';
  
  public const HOLIDAY_REGION_TH = 'TH';
  
  public const HOLIDAY_REGION_TR = 'TR';
  
  public const HOLIDAY_REGION_TW = 'TW';
  
  public const HOLIDAY_REGION_UA = 'UA';
  
  public const HOLIDAY_REGION_US = 'US';
  
  public const HOLIDAY_REGION_VE = 'VE';
  
  public const HOLIDAY_REGION_VN = 'VN';
  
  public const HOLIDAY_REGION_ZA = 'ZA';
  
  public const KMEANS_INITIALIZATION_METHOD_KMEANS_INITIALIZATION_METHOD_UNSPECIFIED = 'KMEANS_INITIALIZATION_METHOD_UNSPECIFIED';
  
  public const KMEANS_INITIALIZATION_METHOD_RANDOM = 'RANDOM';
  
  public const KMEANS_INITIALIZATION_METHOD_CUSTOM = 'CUSTOM';
  
  public const KMEANS_INITIALIZATION_METHOD_KMEANS_PLUS_PLUS = 'KMEANS_PLUS_PLUS';
  
  public const LEARN_RATE_STRATEGY_LEARN_RATE_STRATEGY_UNSPECIFIED = 'LEARN_RATE_STRATEGY_UNSPECIFIED';
  
  public const LEARN_RATE_STRATEGY_LINE_SEARCH = 'LINE_SEARCH';
  
  public const LEARN_RATE_STRATEGY_CONSTANT = 'CONSTANT';
  
  public const LOSS_TYPE_LOSS_TYPE_UNSPECIFIED = 'LOSS_TYPE_UNSPECIFIED';
  
  public const LOSS_TYPE_MEAN_SQUARED_LOSS = 'MEAN_SQUARED_LOSS';
  
  public const LOSS_TYPE_MEAN_LOG_LOSS = 'MEAN_LOG_LOSS';
  
  public const MODEL_REGISTRY_MODEL_REGISTRY_UNSPECIFIED = 'MODEL_REGISTRY_UNSPECIFIED';
  
  public const MODEL_REGISTRY_VERTEX_AI = 'VERTEX_AI';
  
  public const OPTIMIZATION_STRATEGY_OPTIMIZATION_STRATEGY_UNSPECIFIED = 'OPTIMIZATION_STRATEGY_UNSPECIFIED';
  
  public const OPTIMIZATION_STRATEGY_BATCH_GRADIENT_DESCENT = 'BATCH_GRADIENT_DESCENT';
  
  public const OPTIMIZATION_STRATEGY_NORMAL_EQUATION = 'NORMAL_EQUATION';
  
  public const PCA_SOLVER_UNSPECIFIED = 'UNSPECIFIED';
  
  public const PCA_SOLVER_FULL = 'FULL';
  
  public const PCA_SOLVER_RANDOMIZED = 'RANDOMIZED';
  
  public const PCA_SOLVER_AUTO = 'AUTO';
  
  public const RESERVATION_AFFINITY_TYPE_RESERVATION_AFFINITY_TYPE_UNSPECIFIED = 'RESERVATION_AFFINITY_TYPE_UNSPECIFIED';
  
  public const RESERVATION_AFFINITY_TYPE_NO_RESERVATION = 'NO_RESERVATION';
  
  public const RESERVATION_AFFINITY_TYPE_ANY_RESERVATION = 'ANY_RESERVATION';
  
  public const RESERVATION_AFFINITY_TYPE_SPECIFIC_RESERVATION = 'SPECIFIC_RESERVATION';
  
  public const TREE_METHOD_TREE_METHOD_UNSPECIFIED = 'TREE_METHOD_UNSPECIFIED';
  
  public const TREE_METHOD_AUTO = 'AUTO';
  
  public const TREE_METHOD_EXACT = 'EXACT';
  
  public const TREE_METHOD_APPROX = 'APPROX';
  
  public const TREE_METHOD_HIST = 'HIST';
  protected $collection_key = 'vertexAiModelVersionAliases';
  
  public $activationFn;
  
  public $adjustStepChanges;
  
  public $approxGlobalFeatureContrib;
  
  public $autoArima;
  
  public $autoArimaMaxOrder;
  
  public $autoArimaMinOrder;
  
  public $autoClassWeights;
  
  public $batchSize;
  
  public $boosterType;
  
  public $budgetHours;
  
  public $calculatePValues;
  
  public $categoryEncodingMethod;
  
  public $cleanSpikesAndDips;
  
  public $colorSpace;
  
  public $colsampleBylevel;
  
  public $colsampleBynode;
  
  public $colsampleBytree;
  
  public $contributionMetric;
  
  public $dartNormalizeType;
  
  public $dataFrequency;
  
  public $dataSplitColumn;
  
  public $dataSplitEvalFraction;
  
  public $dataSplitMethod;
  
  public $decomposeTimeSeries;
  
  public $dimensionIdColumns;
  
  public $distanceType;
  
  public $dropout;
  
  public $earlyStop;
  
  public $enableGlobalExplain;
  
  public $endpointIdleTtl;
  
  public $feedbackType;
  
  public $fitIntercept;
  
  public $forecastLimitLowerBound;
  
  public $forecastLimitUpperBound;
  
  public $hiddenUnits;
  
  public $holidayRegion;
  
  public $holidayRegions;
  
  public $horizon;
  
  public $hparamTuningObjectives;
  
  public $huggingFaceModelId;
  
  public $includeDrift;
  
  public $initialLearnRate;
  
  public $inputLabelColumns;
  
  public $instanceWeightColumn;
  
  public $integratedGradientsNumSteps;
  
  public $isTestColumn;
  
  public $itemColumn;
  
  public $kmeansInitializationColumn;
  
  public $kmeansInitializationMethod;
  
  public $l1RegActivation;
  
  public $l1Regularization;
  
  public $l2Regularization;
  
  public $labelClassWeights;
  
  public $learnRate;
  
  public $learnRateStrategy;
  
  public $lossType;
  
  public $machineType;
  
  public $maxIterations;
  
  public $maxParallelTrials;
  
  public $maxReplicaCount;
  
  public $maxTimeSeriesLength;
  
  public $maxTreeDepth;
  
  public $minAprioriSupport;
  
  public $minRelativeProgress;
  
  public $minReplicaCount;
  
  public $minSplitLoss;
  
  public $minTimeSeriesLength;
  
  public $minTreeChildWeight;
  
  public $modelGardenModelName;
  
  public $modelRegistry;
  
  public $modelUri;
  protected $nonSeasonalOrderType = ArimaOrder::class;
  protected $nonSeasonalOrderDataType = '';
  
  public $numClusters;
  
  public $numFactors;
  
  public $numParallelTree;
  
  public $numPrincipalComponents;
  
  public $numTrials;
  
  public $optimizationStrategy;
  
  public $optimizer;
  
  public $pcaExplainedVarianceRatio;
  
  public $pcaSolver;
  
  public $reservationAffinityKey;
  
  public $reservationAffinityType;
  
  public $reservationAffinityValues;
  
  public $sampledShapleyNumPaths;
  
  public $scaleFeatures;
  
  public $standardizeFeatures;
  
  public $subsample;
  
  public $tfVersion;
  
  public $timeSeriesDataColumn;
  
  public $timeSeriesIdColumn;
  
  public $timeSeriesIdColumns;
  
  public $timeSeriesLengthFraction;
  
  public $timeSeriesTimestampColumn;
  
  public $treeMethod;
  
  public $trendSmoothingWindowSize;
  
  public $userColumn;
  
  public $vertexAiModelVersionAliases;
  
  public $walsAlpha;
  
  public $warmStart;
  
  public $xgboostVersion;

  
  public function setActivationFn($activationFn)
  {
    $this->activationFn = $activationFn;
  }
  
  public function getActivationFn()
  {
    return $this->activationFn;
  }
  
  public function setAdjustStepChanges($adjustStepChanges)
  {
    $this->adjustStepChanges = $adjustStepChanges;
  }
  
  public function getAdjustStepChanges()
  {
    return $this->adjustStepChanges;
  }
  
  public function setApproxGlobalFeatureContrib($approxGlobalFeatureContrib)
  {
    $this->approxGlobalFeatureContrib = $approxGlobalFeatureContrib;
  }
  
  public function getApproxGlobalFeatureContrib()
  {
    return $this->approxGlobalFeatureContrib;
  }
  
  public function setAutoArima($autoArima)
  {
    $this->autoArima = $autoArima;
  }
  
  public function getAutoArima()
  {
    return $this->autoArima;
  }
  
  public function setAutoArimaMaxOrder($autoArimaMaxOrder)
  {
    $this->autoArimaMaxOrder = $autoArimaMaxOrder;
  }
  
  public function getAutoArimaMaxOrder()
  {
    return $this->autoArimaMaxOrder;
  }
  
  public function setAutoArimaMinOrder($autoArimaMinOrder)
  {
    $this->autoArimaMinOrder = $autoArimaMinOrder;
  }
  
  public function getAutoArimaMinOrder()
  {
    return $this->autoArimaMinOrder;
  }
  
  public function setAutoClassWeights($autoClassWeights)
  {
    $this->autoClassWeights = $autoClassWeights;
  }
  
  public function getAutoClassWeights()
  {
    return $this->autoClassWeights;
  }
  
  public function setBatchSize($batchSize)
  {
    $this->batchSize = $batchSize;
  }
  
  public function getBatchSize()
  {
    return $this->batchSize;
  }
  
  public function setBoosterType($boosterType)
  {
    $this->boosterType = $boosterType;
  }
  
  public function getBoosterType()
  {
    return $this->boosterType;
  }
  public function setBudgetHours($budgetHours)
  {
    $this->budgetHours = $budgetHours;
  }
  public function getBudgetHours()
  {
    return $this->budgetHours;
  }
  
  public function setCalculatePValues($calculatePValues)
  {
    $this->calculatePValues = $calculatePValues;
  }
  
  public function getCalculatePValues()
  {
    return $this->calculatePValues;
  }
  
  public function setCategoryEncodingMethod($categoryEncodingMethod)
  {
    $this->categoryEncodingMethod = $categoryEncodingMethod;
  }
  
  public function getCategoryEncodingMethod()
  {
    return $this->categoryEncodingMethod;
  }
  
  public function setCleanSpikesAndDips($cleanSpikesAndDips)
  {
    $this->cleanSpikesAndDips = $cleanSpikesAndDips;
  }
  
  public function getCleanSpikesAndDips()
  {
    return $this->cleanSpikesAndDips;
  }
  
  public function setColorSpace($colorSpace)
  {
    $this->colorSpace = $colorSpace;
  }
  
  public function getColorSpace()
  {
    return $this->colorSpace;
  }
  public function setColsampleBylevel($colsampleBylevel)
  {
    $this->colsampleBylevel = $colsampleBylevel;
  }
  public function getColsampleBylevel()
  {
    return $this->colsampleBylevel;
  }
  public function setColsampleBynode($colsampleBynode)
  {
    $this->colsampleBynode = $colsampleBynode;
  }
  public function getColsampleBynode()
  {
    return $this->colsampleBynode;
  }
  public function setColsampleBytree($colsampleBytree)
  {
    $this->colsampleBytree = $colsampleBytree;
  }
  public function getColsampleBytree()
  {
    return $this->colsampleBytree;
  }
  
  public function setContributionMetric($contributionMetric)
  {
    $this->contributionMetric = $contributionMetric;
  }
  
  public function getContributionMetric()
  {
    return $this->contributionMetric;
  }
  
  public function setDartNormalizeType($dartNormalizeType)
  {
    $this->dartNormalizeType = $dartNormalizeType;
  }
  
  public function getDartNormalizeType()
  {
    return $this->dartNormalizeType;
  }
  
  public function setDataFrequency($dataFrequency)
  {
    $this->dataFrequency = $dataFrequency;
  }
  
  public function getDataFrequency()
  {
    return $this->dataFrequency;
  }
  
  public function setDataSplitColumn($dataSplitColumn)
  {
    $this->dataSplitColumn = $dataSplitColumn;
  }
  
  public function getDataSplitColumn()
  {
    return $this->dataSplitColumn;
  }
  public function setDataSplitEvalFraction($dataSplitEvalFraction)
  {
    $this->dataSplitEvalFraction = $dataSplitEvalFraction;
  }
  public function getDataSplitEvalFraction()
  {
    return $this->dataSplitEvalFraction;
  }
  
  public function setDataSplitMethod($dataSplitMethod)
  {
    $this->dataSplitMethod = $dataSplitMethod;
  }
  
  public function getDataSplitMethod()
  {
    return $this->dataSplitMethod;
  }
  
  public function setDecomposeTimeSeries($decomposeTimeSeries)
  {
    $this->decomposeTimeSeries = $decomposeTimeSeries;
  }
  
  public function getDecomposeTimeSeries()
  {
    return $this->decomposeTimeSeries;
  }
  
  public function setDimensionIdColumns($dimensionIdColumns)
  {
    $this->dimensionIdColumns = $dimensionIdColumns;
  }
  
  public function getDimensionIdColumns()
  {
    return $this->dimensionIdColumns;
  }
  
  public function setDistanceType($distanceType)
  {
    $this->distanceType = $distanceType;
  }
  
  public function getDistanceType()
  {
    return $this->distanceType;
  }
  public function setDropout($dropout)
  {
    $this->dropout = $dropout;
  }
  public function getDropout()
  {
    return $this->dropout;
  }
  
  public function setEarlyStop($earlyStop)
  {
    $this->earlyStop = $earlyStop;
  }
  
  public function getEarlyStop()
  {
    return $this->earlyStop;
  }
  
  public function setEnableGlobalExplain($enableGlobalExplain)
  {
    $this->enableGlobalExplain = $enableGlobalExplain;
  }
  
  public function getEnableGlobalExplain()
  {
    return $this->enableGlobalExplain;
  }
  
  public function setEndpointIdleTtl($endpointIdleTtl)
  {
    $this->endpointIdleTtl = $endpointIdleTtl;
  }
  
  public function getEndpointIdleTtl()
  {
    return $this->endpointIdleTtl;
  }
  
  public function setFeedbackType($feedbackType)
  {
    $this->feedbackType = $feedbackType;
  }
  
  public function getFeedbackType()
  {
    return $this->feedbackType;
  }
  
  public function setFitIntercept($fitIntercept)
  {
    $this->fitIntercept = $fitIntercept;
  }
  
  public function getFitIntercept()
  {
    return $this->fitIntercept;
  }
  public function setForecastLimitLowerBound($forecastLimitLowerBound)
  {
    $this->forecastLimitLowerBound = $forecastLimitLowerBound;
  }
  public function getForecastLimitLowerBound()
  {
    return $this->forecastLimitLowerBound;
  }
  public function setForecastLimitUpperBound($forecastLimitUpperBound)
  {
    $this->forecastLimitUpperBound = $forecastLimitUpperBound;
  }
  public function getForecastLimitUpperBound()
  {
    return $this->forecastLimitUpperBound;
  }
  
  public function setHiddenUnits($hiddenUnits)
  {
    $this->hiddenUnits = $hiddenUnits;
  }
  
  public function getHiddenUnits()
  {
    return $this->hiddenUnits;
  }
  
  public function setHolidayRegion($holidayRegion)
  {
    $this->holidayRegion = $holidayRegion;
  }
  
  public function getHolidayRegion()
  {
    return $this->holidayRegion;
  }
  
  public function setHolidayRegions($holidayRegions)
  {
    $this->holidayRegions = $holidayRegions;
  }
  
  public function getHolidayRegions()
  {
    return $this->holidayRegions;
  }
  
  public function setHorizon($horizon)
  {
    $this->horizon = $horizon;
  }
  
  public function getHorizon()
  {
    return $this->horizon;
  }
  
  public function setHparamTuningObjectives($hparamTuningObjectives)
  {
    $this->hparamTuningObjectives = $hparamTuningObjectives;
  }
  
  public function getHparamTuningObjectives()
  {
    return $this->hparamTuningObjectives;
  }
  
  public function setHuggingFaceModelId($huggingFaceModelId)
  {
    $this->huggingFaceModelId = $huggingFaceModelId;
  }
  
  public function getHuggingFaceModelId()
  {
    return $this->huggingFaceModelId;
  }
  
  public function setIncludeDrift($includeDrift)
  {
    $this->includeDrift = $includeDrift;
  }
  
  public function getIncludeDrift()
  {
    return $this->includeDrift;
  }
  public function setInitialLearnRate($initialLearnRate)
  {
    $this->initialLearnRate = $initialLearnRate;
  }
  public function getInitialLearnRate()
  {
    return $this->initialLearnRate;
  }
  
  public function setInputLabelColumns($inputLabelColumns)
  {
    $this->inputLabelColumns = $inputLabelColumns;
  }
  
  public function getInputLabelColumns()
  {
    return $this->inputLabelColumns;
  }
  
  public function setInstanceWeightColumn($instanceWeightColumn)
  {
    $this->instanceWeightColumn = $instanceWeightColumn;
  }
  
  public function getInstanceWeightColumn()
  {
    return $this->instanceWeightColumn;
  }
  
  public function setIntegratedGradientsNumSteps($integratedGradientsNumSteps)
  {
    $this->integratedGradientsNumSteps = $integratedGradientsNumSteps;
  }
  
  public function getIntegratedGradientsNumSteps()
  {
    return $this->integratedGradientsNumSteps;
  }
  
  public function setIsTestColumn($isTestColumn)
  {
    $this->isTestColumn = $isTestColumn;
  }
  
  public function getIsTestColumn()
  {
    return $this->isTestColumn;
  }
  
  public function setItemColumn($itemColumn)
  {
    $this->itemColumn = $itemColumn;
  }
  
  public function getItemColumn()
  {
    return $this->itemColumn;
  }
  
  public function setKmeansInitializationColumn($kmeansInitializationColumn)
  {
    $this->kmeansInitializationColumn = $kmeansInitializationColumn;
  }
  
  public function getKmeansInitializationColumn()
  {
    return $this->kmeansInitializationColumn;
  }
  
  public function setKmeansInitializationMethod($kmeansInitializationMethod)
  {
    $this->kmeansInitializationMethod = $kmeansInitializationMethod;
  }
  
  public function getKmeansInitializationMethod()
  {
    return $this->kmeansInitializationMethod;
  }
  public function setL1RegActivation($l1RegActivation)
  {
    $this->l1RegActivation = $l1RegActivation;
  }
  public function getL1RegActivation()
  {
    return $this->l1RegActivation;
  }
  public function setL1Regularization($l1Regularization)
  {
    $this->l1Regularization = $l1Regularization;
  }
  public function getL1Regularization()
  {
    return $this->l1Regularization;
  }
  public function setL2Regularization($l2Regularization)
  {
    $this->l2Regularization = $l2Regularization;
  }
  public function getL2Regularization()
  {
    return $this->l2Regularization;
  }
  public function setLabelClassWeights($labelClassWeights)
  {
    $this->labelClassWeights = $labelClassWeights;
  }
  public function getLabelClassWeights()
  {
    return $this->labelClassWeights;
  }
  public function setLearnRate($learnRate)
  {
    $this->learnRate = $learnRate;
  }
  public function getLearnRate()
  {
    return $this->learnRate;
  }
  
  public function setLearnRateStrategy($learnRateStrategy)
  {
    $this->learnRateStrategy = $learnRateStrategy;
  }
  
  public function getLearnRateStrategy()
  {
    return $this->learnRateStrategy;
  }
  
  public function setLossType($lossType)
  {
    $this->lossType = $lossType;
  }
  
  public function getLossType()
  {
    return $this->lossType;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setMaxIterations($maxIterations)
  {
    $this->maxIterations = $maxIterations;
  }
  
  public function getMaxIterations()
  {
    return $this->maxIterations;
  }
  
  public function setMaxParallelTrials($maxParallelTrials)
  {
    $this->maxParallelTrials = $maxParallelTrials;
  }
  
  public function getMaxParallelTrials()
  {
    return $this->maxParallelTrials;
  }
  
  public function setMaxReplicaCount($maxReplicaCount)
  {
    $this->maxReplicaCount = $maxReplicaCount;
  }
  
  public function getMaxReplicaCount()
  {
    return $this->maxReplicaCount;
  }
  
  public function setMaxTimeSeriesLength($maxTimeSeriesLength)
  {
    $this->maxTimeSeriesLength = $maxTimeSeriesLength;
  }
  
  public function getMaxTimeSeriesLength()
  {
    return $this->maxTimeSeriesLength;
  }
  
  public function setMaxTreeDepth($maxTreeDepth)
  {
    $this->maxTreeDepth = $maxTreeDepth;
  }
  
  public function getMaxTreeDepth()
  {
    return $this->maxTreeDepth;
  }
  public function setMinAprioriSupport($minAprioriSupport)
  {
    $this->minAprioriSupport = $minAprioriSupport;
  }
  public function getMinAprioriSupport()
  {
    return $this->minAprioriSupport;
  }
  public function setMinRelativeProgress($minRelativeProgress)
  {
    $this->minRelativeProgress = $minRelativeProgress;
  }
  public function getMinRelativeProgress()
  {
    return $this->minRelativeProgress;
  }
  
  public function setMinReplicaCount($minReplicaCount)
  {
    $this->minReplicaCount = $minReplicaCount;
  }
  
  public function getMinReplicaCount()
  {
    return $this->minReplicaCount;
  }
  public function setMinSplitLoss($minSplitLoss)
  {
    $this->minSplitLoss = $minSplitLoss;
  }
  public function getMinSplitLoss()
  {
    return $this->minSplitLoss;
  }
  
  public function setMinTimeSeriesLength($minTimeSeriesLength)
  {
    $this->minTimeSeriesLength = $minTimeSeriesLength;
  }
  
  public function getMinTimeSeriesLength()
  {
    return $this->minTimeSeriesLength;
  }
  
  public function setMinTreeChildWeight($minTreeChildWeight)
  {
    $this->minTreeChildWeight = $minTreeChildWeight;
  }
  
  public function getMinTreeChildWeight()
  {
    return $this->minTreeChildWeight;
  }
  
  public function setModelGardenModelName($modelGardenModelName)
  {
    $this->modelGardenModelName = $modelGardenModelName;
  }
  
  public function getModelGardenModelName()
  {
    return $this->modelGardenModelName;
  }
  
  public function setModelRegistry($modelRegistry)
  {
    $this->modelRegistry = $modelRegistry;
  }
  
  public function getModelRegistry()
  {
    return $this->modelRegistry;
  }
  
  public function setModelUri($modelUri)
  {
    $this->modelUri = $modelUri;
  }
  
  public function getModelUri()
  {
    return $this->modelUri;
  }
  
  public function setNonSeasonalOrder(ArimaOrder $nonSeasonalOrder)
  {
    $this->nonSeasonalOrder = $nonSeasonalOrder;
  }
  
  public function getNonSeasonalOrder()
  {
    return $this->nonSeasonalOrder;
  }
  
  public function setNumClusters($numClusters)
  {
    $this->numClusters = $numClusters;
  }
  
  public function getNumClusters()
  {
    return $this->numClusters;
  }
  
  public function setNumFactors($numFactors)
  {
    $this->numFactors = $numFactors;
  }
  
  public function getNumFactors()
  {
    return $this->numFactors;
  }
  
  public function setNumParallelTree($numParallelTree)
  {
    $this->numParallelTree = $numParallelTree;
  }
  
  public function getNumParallelTree()
  {
    return $this->numParallelTree;
  }
  
  public function setNumPrincipalComponents($numPrincipalComponents)
  {
    $this->numPrincipalComponents = $numPrincipalComponents;
  }
  
  public function getNumPrincipalComponents()
  {
    return $this->numPrincipalComponents;
  }
  
  public function setNumTrials($numTrials)
  {
    $this->numTrials = $numTrials;
  }
  
  public function getNumTrials()
  {
    return $this->numTrials;
  }
  
  public function setOptimizationStrategy($optimizationStrategy)
  {
    $this->optimizationStrategy = $optimizationStrategy;
  }
  
  public function getOptimizationStrategy()
  {
    return $this->optimizationStrategy;
  }
  
  public function setOptimizer($optimizer)
  {
    $this->optimizer = $optimizer;
  }
  
  public function getOptimizer()
  {
    return $this->optimizer;
  }
  public function setPcaExplainedVarianceRatio($pcaExplainedVarianceRatio)
  {
    $this->pcaExplainedVarianceRatio = $pcaExplainedVarianceRatio;
  }
  public function getPcaExplainedVarianceRatio()
  {
    return $this->pcaExplainedVarianceRatio;
  }
  
  public function setPcaSolver($pcaSolver)
  {
    $this->pcaSolver = $pcaSolver;
  }
  
  public function getPcaSolver()
  {
    return $this->pcaSolver;
  }
  
  public function setReservationAffinityKey($reservationAffinityKey)
  {
    $this->reservationAffinityKey = $reservationAffinityKey;
  }
  
  public function getReservationAffinityKey()
  {
    return $this->reservationAffinityKey;
  }
  
  public function setReservationAffinityType($reservationAffinityType)
  {
    $this->reservationAffinityType = $reservationAffinityType;
  }
  
  public function getReservationAffinityType()
  {
    return $this->reservationAffinityType;
  }
  
  public function setReservationAffinityValues($reservationAffinityValues)
  {
    $this->reservationAffinityValues = $reservationAffinityValues;
  }
  
  public function getReservationAffinityValues()
  {
    return $this->reservationAffinityValues;
  }
  
  public function setSampledShapleyNumPaths($sampledShapleyNumPaths)
  {
    $this->sampledShapleyNumPaths = $sampledShapleyNumPaths;
  }
  
  public function getSampledShapleyNumPaths()
  {
    return $this->sampledShapleyNumPaths;
  }
  
  public function setScaleFeatures($scaleFeatures)
  {
    $this->scaleFeatures = $scaleFeatures;
  }
  
  public function getScaleFeatures()
  {
    return $this->scaleFeatures;
  }
  
  public function setStandardizeFeatures($standardizeFeatures)
  {
    $this->standardizeFeatures = $standardizeFeatures;
  }
  
  public function getStandardizeFeatures()
  {
    return $this->standardizeFeatures;
  }
  public function setSubsample($subsample)
  {
    $this->subsample = $subsample;
  }
  public function getSubsample()
  {
    return $this->subsample;
  }
  
  public function setTfVersion($tfVersion)
  {
    $this->tfVersion = $tfVersion;
  }
  
  public function getTfVersion()
  {
    return $this->tfVersion;
  }
  
  public function setTimeSeriesDataColumn($timeSeriesDataColumn)
  {
    $this->timeSeriesDataColumn = $timeSeriesDataColumn;
  }
  
  public function getTimeSeriesDataColumn()
  {
    return $this->timeSeriesDataColumn;
  }
  
  public function setTimeSeriesIdColumn($timeSeriesIdColumn)
  {
    $this->timeSeriesIdColumn = $timeSeriesIdColumn;
  }
  
  public function getTimeSeriesIdColumn()
  {
    return $this->timeSeriesIdColumn;
  }
  
  public function setTimeSeriesIdColumns($timeSeriesIdColumns)
  {
    $this->timeSeriesIdColumns = $timeSeriesIdColumns;
  }
  
  public function getTimeSeriesIdColumns()
  {
    return $this->timeSeriesIdColumns;
  }
  public function setTimeSeriesLengthFraction($timeSeriesLengthFraction)
  {
    $this->timeSeriesLengthFraction = $timeSeriesLengthFraction;
  }
  public function getTimeSeriesLengthFraction()
  {
    return $this->timeSeriesLengthFraction;
  }
  
  public function setTimeSeriesTimestampColumn($timeSeriesTimestampColumn)
  {
    $this->timeSeriesTimestampColumn = $timeSeriesTimestampColumn;
  }
  
  public function getTimeSeriesTimestampColumn()
  {
    return $this->timeSeriesTimestampColumn;
  }
  
  public function setTreeMethod($treeMethod)
  {
    $this->treeMethod = $treeMethod;
  }
  
  public function getTreeMethod()
  {
    return $this->treeMethod;
  }
  
  public function setTrendSmoothingWindowSize($trendSmoothingWindowSize)
  {
    $this->trendSmoothingWindowSize = $trendSmoothingWindowSize;
  }
  
  public function getTrendSmoothingWindowSize()
  {
    return $this->trendSmoothingWindowSize;
  }
  
  public function setUserColumn($userColumn)
  {
    $this->userColumn = $userColumn;
  }
  
  public function getUserColumn()
  {
    return $this->userColumn;
  }
  
  public function setVertexAiModelVersionAliases($vertexAiModelVersionAliases)
  {
    $this->vertexAiModelVersionAliases = $vertexAiModelVersionAliases;
  }
  
  public function getVertexAiModelVersionAliases()
  {
    return $this->vertexAiModelVersionAliases;
  }
  public function setWalsAlpha($walsAlpha)
  {
    $this->walsAlpha = $walsAlpha;
  }
  public function getWalsAlpha()
  {
    return $this->walsAlpha;
  }
  
  public function setWarmStart($warmStart)
  {
    $this->warmStart = $warmStart;
  }
  
  public function getWarmStart()
  {
    return $this->warmStart;
  }
  
  public function setXgboostVersion($xgboostVersion)
  {
    $this->xgboostVersion = $xgboostVersion;
  }
  
  public function getXgboostVersion()
  {
    return $this->xgboostVersion;
  }
}


class_alias(TrainingOptions::class, 'Google_Service_Bigquery_TrainingOptions');
