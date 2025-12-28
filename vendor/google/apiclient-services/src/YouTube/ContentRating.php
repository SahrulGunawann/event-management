<?php


namespace Google\Service\YouTube;

class ContentRating extends \Google\Collection
{
  public const ACB_RATING_acbUnspecified = 'acbUnspecified';
  
  public const ACB_RATING_acbE = 'acbE';
  
  public const ACB_RATING_acbP = 'acbP';
  
  public const ACB_RATING_acbC = 'acbC';
  
  public const ACB_RATING_acbG = 'acbG';
  
  public const ACB_RATING_acbPg = 'acbPg';
  
  public const ACB_RATING_acbM = 'acbM';
  
  public const ACB_RATING_acbMa15plus = 'acbMa15plus';
  
  public const ACB_RATING_acbR18plus = 'acbR18plus';
  public const ACB_RATING_acbUnrated = 'acbUnrated';
  public const AGCOM_RATING_agcomUnspecified = 'agcomUnspecified';
  
  public const AGCOM_RATING_agcomT = 'agcomT';
  
  public const AGCOM_RATING_agcomVm14 = 'agcomVm14';
  
  public const AGCOM_RATING_agcomVm18 = 'agcomVm18';
  public const AGCOM_RATING_agcomUnrated = 'agcomUnrated';
  public const ANATEL_RATING_anatelUnspecified = 'anatelUnspecified';
  
  public const ANATEL_RATING_anatelF = 'anatelF';
  
  public const ANATEL_RATING_anatelI = 'anatelI';
  
  public const ANATEL_RATING_anatelI7 = 'anatelI7';
  
  public const ANATEL_RATING_anatelI10 = 'anatelI10';
  
  public const ANATEL_RATING_anatelI12 = 'anatelI12';
  
  public const ANATEL_RATING_anatelR = 'anatelR';
  
  public const ANATEL_RATING_anatelA = 'anatelA';
  public const ANATEL_RATING_anatelUnrated = 'anatelUnrated';
  public const BBFC_RATING_bbfcUnspecified = 'bbfcUnspecified';
  
  public const BBFC_RATING_bbfcU = 'bbfcU';
  
  public const BBFC_RATING_bbfcPg = 'bbfcPg';
  
  public const BBFC_RATING_bbfc12a = 'bbfc12a';
  
  public const BBFC_RATING_bbfc12 = 'bbfc12';
  
  public const BBFC_RATING_bbfc15 = 'bbfc15';
  
  public const BBFC_RATING_bbfc18 = 'bbfc18';
  
  public const BBFC_RATING_bbfcR18 = 'bbfcR18';
  public const BBFC_RATING_bbfcUnrated = 'bbfcUnrated';
  public const BFVC_RATING_bfvcUnspecified = 'bfvcUnspecified';
  
  public const BFVC_RATING_bfvcG = 'bfvcG';
  
  public const BFVC_RATING_bfvcE = 'bfvcE';
  
  public const BFVC_RATING_bfvc13 = 'bfvc13';
  
  public const BFVC_RATING_bfvc15 = 'bfvc15';
  
  public const BFVC_RATING_bfvc18 = 'bfvc18';
  
  public const BFVC_RATING_bfvc20 = 'bfvc20';
  
  public const BFVC_RATING_bfvcB = 'bfvcB';
  public const BFVC_RATING_bfvcUnrated = 'bfvcUnrated';
  public const BMUKK_RATING_bmukkUnspecified = 'bmukkUnspecified';
  
  public const BMUKK_RATING_bmukkAa = 'bmukkAa';
  
  public const BMUKK_RATING_bmukk6 = 'bmukk6';
  
  public const BMUKK_RATING_bmukk8 = 'bmukk8';
  
  public const BMUKK_RATING_bmukk10 = 'bmukk10';
  
  public const BMUKK_RATING_bmukk12 = 'bmukk12';
  
  public const BMUKK_RATING_bmukk14 = 'bmukk14';
  
  public const BMUKK_RATING_bmukk16 = 'bmukk16';
  public const BMUKK_RATING_bmukkUnrated = 'bmukkUnrated';
  public const CATV_RATING_catvUnspecified = 'catvUnspecified';
  
  public const CATV_RATING_catvC = 'catvC';
  
  public const CATV_RATING_catvC8 = 'catvC8';
  
  public const CATV_RATING_catvG = 'catvG';
  
  public const CATV_RATING_catvPg = 'catvPg';
  
  public const CATV_RATING_catv14plus = 'catv14plus';
  
  public const CATV_RATING_catv18plus = 'catv18plus';
  public const CATV_RATING_catvUnrated = 'catvUnrated';
  public const CATV_RATING_catvE = 'catvE';
  public const CATVFR_RATING_catvfrUnspecified = 'catvfrUnspecified';
  
  public const CATVFR_RATING_catvfrG = 'catvfrG';
  
  public const CATVFR_RATING_catvfr8plus = 'catvfr8plus';
  
  public const CATVFR_RATING_catvfr13plus = 'catvfr13plus';
  
  public const CATVFR_RATING_catvfr16plus = 'catvfr16plus';
  
  public const CATVFR_RATING_catvfr18plus = 'catvfr18plus';
  public const CATVFR_RATING_catvfrUnrated = 'catvfrUnrated';
  public const CATVFR_RATING_catvfrE = 'catvfrE';
  public const CBFC_RATING_cbfcUnspecified = 'cbfcUnspecified';
  
  public const CBFC_RATING_cbfcU = 'cbfcU';
  
  public const CBFC_RATING_cbfcUA = 'cbfcUA';
  
  public const CBFC_RATING_cbfcUA7plus = 'cbfcUA7plus';
  
  public const CBFC_RATING_cbfcUA13plus = 'cbfcUA13plus';
  
  public const CBFC_RATING_cbfcUA16plus = 'cbfcUA16plus';
  
  public const CBFC_RATING_cbfcA = 'cbfcA';
  
  public const CBFC_RATING_cbfcS = 'cbfcS';
  public const CBFC_RATING_cbfcUnrated = 'cbfcUnrated';
  public const CCC_RATING_cccUnspecified = 'cccUnspecified';
  
  public const CCC_RATING_cccTe = 'cccTe';
  
  public const CCC_RATING_ccc6 = 'ccc6';
  
  public const CCC_RATING_ccc14 = 'ccc14';
  
  public const CCC_RATING_ccc18 = 'ccc18';
  
  public const CCC_RATING_ccc18v = 'ccc18v';
  
  public const CCC_RATING_ccc18s = 'ccc18s';
  public const CCC_RATING_cccUnrated = 'cccUnrated';
  public const CCE_RATING_cceUnspecified = 'cceUnspecified';
  
  public const CCE_RATING_cceM4 = 'cceM4';
  
  public const CCE_RATING_cceM6 = 'cceM6';
  
  public const CCE_RATING_cceM12 = 'cceM12';
  
  public const CCE_RATING_cceM16 = 'cceM16';
  
  public const CCE_RATING_cceM18 = 'cceM18';
  public const CCE_RATING_cceUnrated = 'cceUnrated';
  
  public const CCE_RATING_cceM14 = 'cceM14';
  public const CHFILM_RATING_chfilmUnspecified = 'chfilmUnspecified';
  
  public const CHFILM_RATING_chfilm0 = 'chfilm0';
  
  public const CHFILM_RATING_chfilm6 = 'chfilm6';
  
  public const CHFILM_RATING_chfilm12 = 'chfilm12';
  
  public const CHFILM_RATING_chfilm16 = 'chfilm16';
  
  public const CHFILM_RATING_chfilm18 = 'chfilm18';
  public const CHFILM_RATING_chfilmUnrated = 'chfilmUnrated';
  public const CHVRS_RATING_chvrsUnspecified = 'chvrsUnspecified';
  
  public const CHVRS_RATING_chvrsG = 'chvrsG';
  
  public const CHVRS_RATING_chvrsPg = 'chvrsPg';
  
  public const CHVRS_RATING_chvrs14a = 'chvrs14a';
  
  public const CHVRS_RATING_chvrs18a = 'chvrs18a';
  
  public const CHVRS_RATING_chvrsR = 'chvrsR';
  
  public const CHVRS_RATING_chvrsE = 'chvrsE';
  public const CHVRS_RATING_chvrsUnrated = 'chvrsUnrated';
  public const CICF_RATING_cicfUnspecified = 'cicfUnspecified';
  
  public const CICF_RATING_cicfE = 'cicfE';
  
  public const CICF_RATING_cicfKtEa = 'cicfKtEa';
  
  public const CICF_RATING_cicfKntEna = 'cicfKntEna';
  public const CICF_RATING_cicfUnrated = 'cicfUnrated';
  public const CNA_RATING_cnaUnspecified = 'cnaUnspecified';
  
  public const CNA_RATING_cnaAp = 'cnaAp';
  
  public const CNA_RATING_cna12 = 'cna12';
  
  public const CNA_RATING_cna15 = 'cna15';
  
  public const CNA_RATING_cna18 = 'cna18';
  
  public const CNA_RATING_cna18plus = 'cna18plus';
  public const CNA_RATING_cnaUnrated = 'cnaUnrated';
  public const CNC_RATING_cncUnspecified = 'cncUnspecified';
  
  public const CNC_RATING_cncT = 'cncT';
  
  public const CNC_RATING_cnc10 = 'cnc10';
  
  public const CNC_RATING_cnc12 = 'cnc12';
  
  public const CNC_RATING_cnc16 = 'cnc16';
  
  public const CNC_RATING_cnc18 = 'cnc18';
  
  public const CNC_RATING_cncE = 'cncE';
  
  public const CNC_RATING_cncInterdiction = 'cncInterdiction';
  public const CNC_RATING_cncUnrated = 'cncUnrated';
  public const CSA_RATING_csaUnspecified = 'csaUnspecified';
  
  public const CSA_RATING_csaT = 'csaT';
  
  public const CSA_RATING_csa10 = 'csa10';
  
  public const CSA_RATING_csa12 = 'csa12';
  
  public const CSA_RATING_csa16 = 'csa16';
  
  public const CSA_RATING_csa18 = 'csa18';
  
  public const CSA_RATING_csaInterdiction = 'csaInterdiction';
  public const CSA_RATING_csaUnrated = 'csaUnrated';
  public const CSCF_RATING_cscfUnspecified = 'cscfUnspecified';
  
  public const CSCF_RATING_cscfAl = 'cscfAl';
  
  public const CSCF_RATING_cscfA = 'cscfA';
  
  public const CSCF_RATING_cscf6 = 'cscf6';
  
  public const CSCF_RATING_cscf9 = 'cscf9';
  
  public const CSCF_RATING_cscf12 = 'cscf12';
  
  public const CSCF_RATING_cscf16 = 'cscf16';
  
  public const CSCF_RATING_cscf18 = 'cscf18';
  public const CSCF_RATING_cscfUnrated = 'cscfUnrated';
  public const CZFILM_RATING_czfilmUnspecified = 'czfilmUnspecified';
  
  public const CZFILM_RATING_czfilmU = 'czfilmU';
  
  public const CZFILM_RATING_czfilm12 = 'czfilm12';
  
  public const CZFILM_RATING_czfilm14 = 'czfilm14';
  
  public const CZFILM_RATING_czfilm18 = 'czfilm18';
  public const CZFILM_RATING_czfilmUnrated = 'czfilmUnrated';
  public const DJCTQ_RATING_djctqUnspecified = 'djctqUnspecified';
  
  public const DJCTQ_RATING_djctqL = 'djctqL';
  
  public const DJCTQ_RATING_djctq10 = 'djctq10';
  
  public const DJCTQ_RATING_djctq12 = 'djctq12';
  
  public const DJCTQ_RATING_djctq14 = 'djctq14';
  
  public const DJCTQ_RATING_djctq16 = 'djctq16';
  
  public const DJCTQ_RATING_djctq18 = 'djctq18';
  public const DJCTQ_RATING_djctqEr = 'djctqEr';
  public const DJCTQ_RATING_djctqL10 = 'djctqL10';
  public const DJCTQ_RATING_djctqL12 = 'djctqL12';
  public const DJCTQ_RATING_djctqL14 = 'djctqL14';
  public const DJCTQ_RATING_djctqL16 = 'djctqL16';
  public const DJCTQ_RATING_djctqL18 = 'djctqL18';
  public const DJCTQ_RATING_djctq1012 = 'djctq1012';
  public const DJCTQ_RATING_djctq1014 = 'djctq1014';
  public const DJCTQ_RATING_djctq1016 = 'djctq1016';
  public const DJCTQ_RATING_djctq1018 = 'djctq1018';
  public const DJCTQ_RATING_djctq1214 = 'djctq1214';
  public const DJCTQ_RATING_djctq1216 = 'djctq1216';
  public const DJCTQ_RATING_djctq1218 = 'djctq1218';
  public const DJCTQ_RATING_djctq1416 = 'djctq1416';
  public const DJCTQ_RATING_djctq1418 = 'djctq1418';
  public const DJCTQ_RATING_djctq1618 = 'djctq1618';
  public const DJCTQ_RATING_djctqUnrated = 'djctqUnrated';
  public const ECBMCT_RATING_ecbmctUnspecified = 'ecbmctUnspecified';
  
  public const ECBMCT_RATING_ecbmctG = 'ecbmctG';
  
  public const ECBMCT_RATING_ecbmct7a = 'ecbmct7a';
  
  public const ECBMCT_RATING_ecbmct7plus = 'ecbmct7plus';
  
  public const ECBMCT_RATING_ecbmct13a = 'ecbmct13a';
  
  public const ECBMCT_RATING_ecbmct13plus = 'ecbmct13plus';
  
  public const ECBMCT_RATING_ecbmct15a = 'ecbmct15a';
  
  public const ECBMCT_RATING_ecbmct15plus = 'ecbmct15plus';
  
  public const ECBMCT_RATING_ecbmct18plus = 'ecbmct18plus';
  public const ECBMCT_RATING_ecbmctUnrated = 'ecbmctUnrated';
  public const EEFILM_RATING_eefilmUnspecified = 'eefilmUnspecified';
  
  public const EEFILM_RATING_eefilmPere = 'eefilmPere';
  
  public const EEFILM_RATING_eefilmL = 'eefilmL';
  
  public const EEFILM_RATING_eefilmMs6 = 'eefilmMs6';
  
  public const EEFILM_RATING_eefilmK6 = 'eefilmK6';
  
  public const EEFILM_RATING_eefilmMs12 = 'eefilmMs12';
  
  public const EEFILM_RATING_eefilmK12 = 'eefilmK12';
  
  public const EEFILM_RATING_eefilmK14 = 'eefilmK14';
  
  public const EEFILM_RATING_eefilmK16 = 'eefilmK16';
  public const EEFILM_RATING_eefilmUnrated = 'eefilmUnrated';
  public const EGFILM_RATING_egfilmUnspecified = 'egfilmUnspecified';
  
  public const EGFILM_RATING_egfilmGn = 'egfilmGn';
  
  public const EGFILM_RATING_egfilm18 = 'egfilm18';
  
  public const EGFILM_RATING_egfilmBn = 'egfilmBn';
  public const EGFILM_RATING_egfilmUnrated = 'egfilmUnrated';
  public const EIRIN_RATING_eirinUnspecified = 'eirinUnspecified';
  
  public const EIRIN_RATING_eirinG = 'eirinG';
  
  public const EIRIN_RATING_eirinPg12 = 'eirinPg12';
  
  public const EIRIN_RATING_eirinR15plus = 'eirinR15plus';
  
  public const EIRIN_RATING_eirinR18plus = 'eirinR18plus';
  public const EIRIN_RATING_eirinUnrated = 'eirinUnrated';
  public const FCBM_RATING_fcbmUnspecified = 'fcbmUnspecified';
  
  public const FCBM_RATING_fcbmU = 'fcbmU';
  
  public const FCBM_RATING_fcbmPg13 = 'fcbmPg13';
  
  public const FCBM_RATING_fcbmP13 = 'fcbmP13';
  
  public const FCBM_RATING_fcbm18 = 'fcbm18';
  
  public const FCBM_RATING_fcbm18sx = 'fcbm18sx';
  
  public const FCBM_RATING_fcbm18pa = 'fcbm18pa';
  
  public const FCBM_RATING_fcbm18sg = 'fcbm18sg';
  
  public const FCBM_RATING_fcbm18pl = 'fcbm18pl';
  public const FCBM_RATING_fcbmUnrated = 'fcbmUnrated';
  public const FCO_RATING_fcoUnspecified = 'fcoUnspecified';
  
  public const FCO_RATING_fcoI = 'fcoI';
  
  public const FCO_RATING_fcoIia = 'fcoIia';
  
  public const FCO_RATING_fcoIib = 'fcoIib';
  
  public const FCO_RATING_fcoIi = 'fcoIi';
  
  public const FCO_RATING_fcoIii = 'fcoIii';
  public const FCO_RATING_fcoUnrated = 'fcoUnrated';
  public const FMOC_RATING_fmocUnspecified = 'fmocUnspecified';
  
  public const FMOC_RATING_fmocU = 'fmocU';
  
  public const FMOC_RATING_fmoc10 = 'fmoc10';
  
  public const FMOC_RATING_fmoc12 = 'fmoc12';
  
  public const FMOC_RATING_fmoc16 = 'fmoc16';
  
  public const FMOC_RATING_fmoc18 = 'fmoc18';
  
  public const FMOC_RATING_fmocE = 'fmocE';
  public const FMOC_RATING_fmocUnrated = 'fmocUnrated';
  public const FPB_RATING_fpbUnspecified = 'fpbUnspecified';
  
  public const FPB_RATING_fpbA = 'fpbA';
  
  public const FPB_RATING_fpbPg = 'fpbPg';
  
  public const FPB_RATING_fpb79Pg = 'fpb79Pg';
  
  public const FPB_RATING_fpb1012Pg = 'fpb1012Pg';
  
  public const FPB_RATING_fpb13 = 'fpb13';
  
  public const FPB_RATING_fpb16 = 'fpb16';
  
  public const FPB_RATING_fpb18 = 'fpb18';
  
  public const FPB_RATING_fpbX18 = 'fpbX18';
  
  public const FPB_RATING_fpbXx = 'fpbXx';
  public const FPB_RATING_fpbUnrated = 'fpbUnrated';
  
  public const FPB_RATING_fpb10 = 'fpb10';
  public const FSK_RATING_fskUnspecified = 'fskUnspecified';
  
  public const FSK_RATING_fsk0 = 'fsk0';
  
  public const FSK_RATING_fsk6 = 'fsk6';
  
  public const FSK_RATING_fsk12 = 'fsk12';
  
  public const FSK_RATING_fsk16 = 'fsk16';
  
  public const FSK_RATING_fsk18 = 'fsk18';
  public const FSK_RATING_fskUnrated = 'fskUnrated';
  public const GRFILM_RATING_grfilmUnspecified = 'grfilmUnspecified';
  
  public const GRFILM_RATING_grfilmK = 'grfilmK';
  
  public const GRFILM_RATING_grfilmE = 'grfilmE';
  
  public const GRFILM_RATING_grfilmK12 = 'grfilmK12';
  
  public const GRFILM_RATING_grfilmK13 = 'grfilmK13';
  
  public const GRFILM_RATING_grfilmK15 = 'grfilmK15';
  
  public const GRFILM_RATING_grfilmK17 = 'grfilmK17';
  
  public const GRFILM_RATING_grfilmK18 = 'grfilmK18';
  public const GRFILM_RATING_grfilmUnrated = 'grfilmUnrated';
  public const ICAA_RATING_icaaUnspecified = 'icaaUnspecified';
  
  public const ICAA_RATING_icaaApta = 'icaaApta';
  
  public const ICAA_RATING_icaa7 = 'icaa7';
  
  public const ICAA_RATING_icaa12 = 'icaa12';
  
  public const ICAA_RATING_icaa13 = 'icaa13';
  
  public const ICAA_RATING_icaa16 = 'icaa16';
  
  public const ICAA_RATING_icaa18 = 'icaa18';
  
  public const ICAA_RATING_icaaX = 'icaaX';
  public const ICAA_RATING_icaaUnrated = 'icaaUnrated';
  public const IFCO_RATING_ifcoUnspecified = 'ifcoUnspecified';
  
  public const IFCO_RATING_ifcoG = 'ifcoG';
  
  public const IFCO_RATING_ifcoPg = 'ifcoPg';
  
  public const IFCO_RATING_ifco12 = 'ifco12';
  
  public const IFCO_RATING_ifco12a = 'ifco12a';
  
  public const IFCO_RATING_ifco15 = 'ifco15';
  
  public const IFCO_RATING_ifco15a = 'ifco15a';
  
  public const IFCO_RATING_ifco16 = 'ifco16';
  
  public const IFCO_RATING_ifco18 = 'ifco18';
  public const IFCO_RATING_ifcoUnrated = 'ifcoUnrated';
  public const ILFILM_RATING_ilfilmUnspecified = 'ilfilmUnspecified';
  
  public const ILFILM_RATING_ilfilmAa = 'ilfilmAa';
  
  public const ILFILM_RATING_ilfilm12 = 'ilfilm12';
  
  public const ILFILM_RATING_ilfilm14 = 'ilfilm14';
  
  public const ILFILM_RATING_ilfilm16 = 'ilfilm16';
  
  public const ILFILM_RATING_ilfilm18 = 'ilfilm18';
  public const ILFILM_RATING_ilfilmUnrated = 'ilfilmUnrated';
  public const INCAA_RATING_incaaUnspecified = 'incaaUnspecified';
  
  public const INCAA_RATING_incaaAtp = 'incaaAtp';
  
  public const INCAA_RATING_incaaSam13 = 'incaaSam13';
  
  public const INCAA_RATING_incaaSam16 = 'incaaSam16';
  
  public const INCAA_RATING_incaaSam18 = 'incaaSam18';
  
  public const INCAA_RATING_incaaC = 'incaaC';
  public const INCAA_RATING_incaaUnrated = 'incaaUnrated';
  public const KFCB_RATING_kfcbUnspecified = 'kfcbUnspecified';
  
  public const KFCB_RATING_kfcbG = 'kfcbG';
  
  public const KFCB_RATING_kfcbPg = 'kfcbPg';
  
  public const KFCB_RATING_kfcb16plus = 'kfcb16plus';
  
  public const KFCB_RATING_kfcbR = 'kfcbR';
  public const KFCB_RATING_kfcbUnrated = 'kfcbUnrated';
  public const KIJKWIJZER_RATING_kijkwijzerUnspecified = 'kijkwijzerUnspecified';
  
  public const KIJKWIJZER_RATING_kijkwijzerAl = 'kijkwijzerAl';
  
  public const KIJKWIJZER_RATING_kijkwijzer6 = 'kijkwijzer6';
  
  public const KIJKWIJZER_RATING_kijkwijzer9 = 'kijkwijzer9';
  
  public const KIJKWIJZER_RATING_kijkwijzer12 = 'kijkwijzer12';
  
  public const KIJKWIJZER_RATING_kijkwijzer16 = 'kijkwijzer16';
  public const KIJKWIJZER_RATING_kijkwijzer18 = 'kijkwijzer18';
  public const KIJKWIJZER_RATING_kijkwijzerUnrated = 'kijkwijzerUnrated';
  public const KMRB_RATING_kmrbUnspecified = 'kmrbUnspecified';
  
  public const KMRB_RATING_kmrbAll = 'kmrbAll';
  
  public const KMRB_RATING_kmrb12plus = 'kmrb12plus';
  
  public const KMRB_RATING_kmrb15plus = 'kmrb15plus';
  public const KMRB_RATING_kmrbTeenr = 'kmrbTeenr';
  
  public const KMRB_RATING_kmrbR = 'kmrbR';
  public const KMRB_RATING_kmrbUnrated = 'kmrbUnrated';
  public const LSF_RATING_lsfUnspecified = 'lsfUnspecified';
  
  public const LSF_RATING_lsfSu = 'lsfSu';
  
  public const LSF_RATING_lsfA = 'lsfA';
  
  public const LSF_RATING_lsfBo = 'lsfBo';
  
  public const LSF_RATING_lsf13 = 'lsf13';
  
  public const LSF_RATING_lsfR = 'lsfR';
  
  public const LSF_RATING_lsf17 = 'lsf17';
  
  public const LSF_RATING_lsfD = 'lsfD';
  
  public const LSF_RATING_lsf21 = 'lsf21';
  
  public const LSF_RATING_lsfUnrated = 'lsfUnrated';
  public const MCCAA_RATING_mccaaUnspecified = 'mccaaUnspecified';
  
  public const MCCAA_RATING_mccaaU = 'mccaaU';
  
  public const MCCAA_RATING_mccaaPg = 'mccaaPg';
  
  public const MCCAA_RATING_mccaa12a = 'mccaa12a';
  
  public const MCCAA_RATING_mccaa12 = 'mccaa12';
  
  public const MCCAA_RATING_mccaa14 = 'mccaa14';
  
  public const MCCAA_RATING_mccaa15 = 'mccaa15';
  
  public const MCCAA_RATING_mccaa16 = 'mccaa16';
  
  public const MCCAA_RATING_mccaa18 = 'mccaa18';
  public const MCCAA_RATING_mccaaUnrated = 'mccaaUnrated';
  public const MCCYP_RATING_mccypUnspecified = 'mccypUnspecified';
  
  public const MCCYP_RATING_mccypA = 'mccypA';
  
  public const MCCYP_RATING_mccyp7 = 'mccyp7';
  
  public const MCCYP_RATING_mccyp11 = 'mccyp11';
  
  public const MCCYP_RATING_mccyp15 = 'mccyp15';
  public const MCCYP_RATING_mccypUnrated = 'mccypUnrated';
  public const MCST_RATING_mcstUnspecified = 'mcstUnspecified';
  
  public const MCST_RATING_mcstP = 'mcstP';
  
  public const MCST_RATING_mcst0 = 'mcst0';
  
  public const MCST_RATING_mcstC13 = 'mcstC13';
  
  public const MCST_RATING_mcstC16 = 'mcstC16';
  
  public const MCST_RATING_mcst16plus = 'mcst16plus';
  
  public const MCST_RATING_mcstC18 = 'mcstC18';
  
  public const MCST_RATING_mcstGPg = 'mcstGPg';
  public const MCST_RATING_mcstUnrated = 'mcstUnrated';
  public const MDA_RATING_mdaUnspecified = 'mdaUnspecified';
  
  public const MDA_RATING_mdaG = 'mdaG';
  
  public const MDA_RATING_mdaPg = 'mdaPg';
  
  public const MDA_RATING_mdaPg13 = 'mdaPg13';
  
  public const MDA_RATING_mdaNc16 = 'mdaNc16';
  
  public const MDA_RATING_mdaM18 = 'mdaM18';
  
  public const MDA_RATING_mdaR21 = 'mdaR21';
  public const MDA_RATING_mdaUnrated = 'mdaUnrated';
  public const MEDIETILSYNET_RATING_medietilsynetUnspecified = 'medietilsynetUnspecified';
  
  public const MEDIETILSYNET_RATING_medietilsynetA = 'medietilsynetA';
  
  public const MEDIETILSYNET_RATING_medietilsynet6 = 'medietilsynet6';
  
  public const MEDIETILSYNET_RATING_medietilsynet7 = 'medietilsynet7';
  
  public const MEDIETILSYNET_RATING_medietilsynet9 = 'medietilsynet9';
  
  public const MEDIETILSYNET_RATING_medietilsynet11 = 'medietilsynet11';
  
  public const MEDIETILSYNET_RATING_medietilsynet12 = 'medietilsynet12';
  
  public const MEDIETILSYNET_RATING_medietilsynet15 = 'medietilsynet15';
  
  public const MEDIETILSYNET_RATING_medietilsynet18 = 'medietilsynet18';
  public const MEDIETILSYNET_RATING_medietilsynetUnrated = 'medietilsynetUnrated';
  public const MEKU_RATING_mekuUnspecified = 'mekuUnspecified';
  
  public const MEKU_RATING_mekuS = 'mekuS';
  
  public const MEKU_RATING_meku7 = 'meku7';
  
  public const MEKU_RATING_meku12 = 'meku12';
  
  public const MEKU_RATING_meku16 = 'meku16';
  
  public const MEKU_RATING_meku18 = 'meku18';
  public const MEKU_RATING_mekuUnrated = 'mekuUnrated';
  public const MENA_MPAA_RATING_menaMpaaUnspecified = 'menaMpaaUnspecified';
  
  public const MENA_MPAA_RATING_menaMpaaG = 'menaMpaaG';
  
  public const MENA_MPAA_RATING_menaMpaaPg = 'menaMpaaPg';
  
  public const MENA_MPAA_RATING_menaMpaaPg13 = 'menaMpaaPg13';
  
  public const MENA_MPAA_RATING_menaMpaaR = 'menaMpaaR';
  
  public const MENA_MPAA_RATING_menaMpaaUnrated = 'menaMpaaUnrated';
  public const MIBAC_RATING_mibacUnspecified = 'mibacUnspecified';
  public const MIBAC_RATING_mibacT = 'mibacT';
  public const MIBAC_RATING_mibacVap = 'mibacVap';
  public const MIBAC_RATING_mibacVm6 = 'mibacVm6';
  public const MIBAC_RATING_mibacVm12 = 'mibacVm12';
  public const MIBAC_RATING_mibacVm14 = 'mibacVm14';
  public const MIBAC_RATING_mibacVm16 = 'mibacVm16';
  public const MIBAC_RATING_mibacVm18 = 'mibacVm18';
  public const MIBAC_RATING_mibacUnrated = 'mibacUnrated';
  public const MOC_RATING_mocUnspecified = 'mocUnspecified';
  
  public const MOC_RATING_mocE = 'mocE';
  
  public const MOC_RATING_mocT = 'mocT';
  
  public const MOC_RATING_moc7 = 'moc7';
  
  public const MOC_RATING_moc12 = 'moc12';
  
  public const MOC_RATING_moc15 = 'moc15';
  
  public const MOC_RATING_moc18 = 'moc18';
  
  public const MOC_RATING_mocX = 'mocX';
  
  public const MOC_RATING_mocBanned = 'mocBanned';
  public const MOC_RATING_mocUnrated = 'mocUnrated';
  public const MOCTW_RATING_moctwUnspecified = 'moctwUnspecified';
  
  public const MOCTW_RATING_moctwG = 'moctwG';
  
  public const MOCTW_RATING_moctwP = 'moctwP';
  
  public const MOCTW_RATING_moctwPg = 'moctwPg';
  
  public const MOCTW_RATING_moctwR = 'moctwR';
  public const MOCTW_RATING_moctwUnrated = 'moctwUnrated';
  
  public const MOCTW_RATING_moctwR12 = 'moctwR12';
  
  public const MOCTW_RATING_moctwR15 = 'moctwR15';
  public const MPAA_RATING_mpaaUnspecified = 'mpaaUnspecified';
  
  public const MPAA_RATING_mpaaG = 'mpaaG';
  
  public const MPAA_RATING_mpaaPg = 'mpaaPg';
  
  public const MPAA_RATING_mpaaPg13 = 'mpaaPg13';
  
  public const MPAA_RATING_mpaaR = 'mpaaR';
  
  public const MPAA_RATING_mpaaNc17 = 'mpaaNc17';
  
  public const MPAA_RATING_mpaaX = 'mpaaX';
  public const MPAA_RATING_mpaaUnrated = 'mpaaUnrated';
  public const MPAAT_RATING_mpaatUnspecified = 'mpaatUnspecified';
  
  public const MPAAT_RATING_mpaatGb = 'mpaatGb';
  
  public const MPAAT_RATING_mpaatRb = 'mpaatRb';
  public const MTRCB_RATING_mtrcbUnspecified = 'mtrcbUnspecified';
  
  public const MTRCB_RATING_mtrcbG = 'mtrcbG';
  
  public const MTRCB_RATING_mtrcbPg = 'mtrcbPg';
  
  public const MTRCB_RATING_mtrcbR13 = 'mtrcbR13';
  
  public const MTRCB_RATING_mtrcbR16 = 'mtrcbR16';
  
  public const MTRCB_RATING_mtrcbR18 = 'mtrcbR18';
  
  public const MTRCB_RATING_mtrcbX = 'mtrcbX';
  public const MTRCB_RATING_mtrcbUnrated = 'mtrcbUnrated';
  public const NBC_RATING_nbcUnspecified = 'nbcUnspecified';
  
  public const NBC_RATING_nbcG = 'nbcG';
  
  public const NBC_RATING_nbcPg = 'nbcPg';
  
  public const NBC_RATING_nbc12plus = 'nbc12plus';
  
  public const NBC_RATING_nbc15plus = 'nbc15plus';
  
  public const NBC_RATING_nbc18plus = 'nbc18plus';
  
  public const NBC_RATING_nbc18plusr = 'nbc18plusr';
  
  public const NBC_RATING_nbcPu = 'nbcPu';
  public const NBC_RATING_nbcUnrated = 'nbcUnrated';
  public const NBCPL_RATING_nbcplUnspecified = 'nbcplUnspecified';
  public const NBCPL_RATING_nbcplI = 'nbcplI';
  public const NBCPL_RATING_nbcplIi = 'nbcplIi';
  public const NBCPL_RATING_nbcplIii = 'nbcplIii';
  public const NBCPL_RATING_nbcplIv = 'nbcplIv';
  public const NBCPL_RATING_nbcpl18plus = 'nbcpl18plus';
  public const NBCPL_RATING_nbcplUnrated = 'nbcplUnrated';
  public const NFRC_RATING_nfrcUnspecified = 'nfrcUnspecified';
  
  public const NFRC_RATING_nfrcA = 'nfrcA';
  
  public const NFRC_RATING_nfrcB = 'nfrcB';
  
  public const NFRC_RATING_nfrcC = 'nfrcC';
  
  public const NFRC_RATING_nfrcD = 'nfrcD';
  
  public const NFRC_RATING_nfrcX = 'nfrcX';
  public const NFRC_RATING_nfrcUnrated = 'nfrcUnrated';
  public const NFVCB_RATING_nfvcbUnspecified = 'nfvcbUnspecified';
  
  public const NFVCB_RATING_nfvcbG = 'nfvcbG';
  
  public const NFVCB_RATING_nfvcbPg = 'nfvcbPg';
  
  public const NFVCB_RATING_nfvcb12 = 'nfvcb12';
  
  public const NFVCB_RATING_nfvcb12a = 'nfvcb12a';
  
  public const NFVCB_RATING_nfvcb15 = 'nfvcb15';
  
  public const NFVCB_RATING_nfvcb18 = 'nfvcb18';
  
  public const NFVCB_RATING_nfvcbRe = 'nfvcbRe';
  public const NFVCB_RATING_nfvcbUnrated = 'nfvcbUnrated';
  public const NKCLV_RATING_nkclvUnspecified = 'nkclvUnspecified';
  
  public const NKCLV_RATING_nkclvU = 'nkclvU';
  
  public const NKCLV_RATING_nkclv7plus = 'nkclv7plus';
  
  public const NKCLV_RATING_nkclv12plus = 'nkclv12plus';
  
  public const NKCLV_RATING_nkclv16plus = 'nkclv16plus';
  
  public const NKCLV_RATING_nkclv18plus = 'nkclv18plus';
  public const NKCLV_RATING_nkclvUnrated = 'nkclvUnrated';
  public const NMC_RATING_nmcUnspecified = 'nmcUnspecified';
  
  public const NMC_RATING_nmcG = 'nmcG';
  
  public const NMC_RATING_nmcPg = 'nmcPg';
  
  public const NMC_RATING_nmcPg13 = 'nmcPg13';
  
  public const NMC_RATING_nmcPg15 = 'nmcPg15';
  
  public const NMC_RATING_nmc15plus = 'nmc15plus';
  
  public const NMC_RATING_nmc18plus = 'nmc18plus';
  
  public const NMC_RATING_nmc18tc = 'nmc18tc';
  public const NMC_RATING_nmcUnrated = 'nmcUnrated';
  public const OFLC_RATING_oflcUnspecified = 'oflcUnspecified';
  
  public const OFLC_RATING_oflcG = 'oflcG';
  
  public const OFLC_RATING_oflcPg = 'oflcPg';
  
  public const OFLC_RATING_oflcM = 'oflcM';
  
  public const OFLC_RATING_oflcR13 = 'oflcR13';
  
  public const OFLC_RATING_oflcR15 = 'oflcR15';
  
  public const OFLC_RATING_oflcR16 = 'oflcR16';
  
  public const OFLC_RATING_oflcR18 = 'oflcR18';
  public const OFLC_RATING_oflcUnrated = 'oflcUnrated';
  
  public const OFLC_RATING_oflcRp13 = 'oflcRp13';
  
  public const OFLC_RATING_oflcRp16 = 'oflcRp16';
  
  public const OFLC_RATING_oflcRp18 = 'oflcRp18';
  public const PEFILM_RATING_pefilmUnspecified = 'pefilmUnspecified';
  
  public const PEFILM_RATING_pefilmPt = 'pefilmPt';
  
  public const PEFILM_RATING_pefilmPg = 'pefilmPg';
  
  public const PEFILM_RATING_pefilm14 = 'pefilm14';
  
  public const PEFILM_RATING_pefilm18 = 'pefilm18';
  public const PEFILM_RATING_pefilmUnrated = 'pefilmUnrated';
  public const RCNOF_RATING_rcnofUnspecified = 'rcnofUnspecified';
  public const RCNOF_RATING_rcnofI = 'rcnofI';
  public const RCNOF_RATING_rcnofIi = 'rcnofIi';
  public const RCNOF_RATING_rcnofIii = 'rcnofIii';
  public const RCNOF_RATING_rcnofIv = 'rcnofIv';
  public const RCNOF_RATING_rcnofV = 'rcnofV';
  public const RCNOF_RATING_rcnofVi = 'rcnofVi';
  public const RCNOF_RATING_rcnofUnrated = 'rcnofUnrated';
  public const RESORTEVIOLENCIA_RATING_resorteviolenciaUnspecified = 'resorteviolenciaUnspecified';
  
  public const RESORTEVIOLENCIA_RATING_resorteviolenciaA = 'resorteviolenciaA';
  
  public const RESORTEVIOLENCIA_RATING_resorteviolenciaB = 'resorteviolenciaB';
  
  public const RESORTEVIOLENCIA_RATING_resorteviolenciaC = 'resorteviolenciaC';
  
  public const RESORTEVIOLENCIA_RATING_resorteviolenciaD = 'resorteviolenciaD';
  
  public const RESORTEVIOLENCIA_RATING_resorteviolenciaE = 'resorteviolenciaE';
  public const RESORTEVIOLENCIA_RATING_resorteviolenciaUnrated = 'resorteviolenciaUnrated';
  public const RTC_RATING_rtcUnspecified = 'rtcUnspecified';
  
  public const RTC_RATING_rtcAa = 'rtcAa';
  
  public const RTC_RATING_rtcA = 'rtcA';
  
  public const RTC_RATING_rtcB = 'rtcB';
  
  public const RTC_RATING_rtcB15 = 'rtcB15';
  
  public const RTC_RATING_rtcC = 'rtcC';
  
  public const RTC_RATING_rtcD = 'rtcD';
  public const RTC_RATING_rtcUnrated = 'rtcUnrated';
  public const RTE_RATING_rteUnspecified = 'rteUnspecified';
  
  public const RTE_RATING_rteGa = 'rteGa';
  
  public const RTE_RATING_rteCh = 'rteCh';
  
  public const RTE_RATING_rtePs = 'rtePs';
  
  public const RTE_RATING_rteMa = 'rteMa';
  public const RTE_RATING_rteUnrated = 'rteUnrated';
  public const RUSSIA_RATING_russiaUnspecified = 'russiaUnspecified';
  
  public const RUSSIA_RATING_russia0 = 'russia0';
  
  public const RUSSIA_RATING_russia6 = 'russia6';
  
  public const RUSSIA_RATING_russia12 = 'russia12';
  
  public const RUSSIA_RATING_russia16 = 'russia16';
  
  public const RUSSIA_RATING_russia18 = 'russia18';
  public const RUSSIA_RATING_russiaUnrated = 'russiaUnrated';
  public const SKFILM_RATING_skfilmUnspecified = 'skfilmUnspecified';
  
  public const SKFILM_RATING_skfilmG = 'skfilmG';
  
  public const SKFILM_RATING_skfilmP2 = 'skfilmP2';
  
  public const SKFILM_RATING_skfilmP5 = 'skfilmP5';
  
  public const SKFILM_RATING_skfilmP8 = 'skfilmP8';
  public const SKFILM_RATING_skfilmUnrated = 'skfilmUnrated';
  public const SMAIS_RATING_smaisUnspecified = 'smaisUnspecified';
  
  public const SMAIS_RATING_smaisL = 'smaisL';
  
  public const SMAIS_RATING_smais7 = 'smais7';
  
  public const SMAIS_RATING_smais12 = 'smais12';
  
  public const SMAIS_RATING_smais14 = 'smais14';
  
  public const SMAIS_RATING_smais16 = 'smais16';
  
  public const SMAIS_RATING_smais18 = 'smais18';
  public const SMAIS_RATING_smaisUnrated = 'smaisUnrated';
  public const SMSA_RATING_smsaUnspecified = 'smsaUnspecified';
  
  public const SMSA_RATING_smsaA = 'smsaA';
  
  public const SMSA_RATING_smsa7 = 'smsa7';
  
  public const SMSA_RATING_smsa11 = 'smsa11';
  
  public const SMSA_RATING_smsa15 = 'smsa15';
  public const SMSA_RATING_smsaUnrated = 'smsaUnrated';
  public const TVPG_RATING_tvpgUnspecified = 'tvpgUnspecified';
  
  public const TVPG_RATING_tvpgY = 'tvpgY';
  
  public const TVPG_RATING_tvpgY7 = 'tvpgY7';
  
  public const TVPG_RATING_tvpgY7Fv = 'tvpgY7Fv';
  
  public const TVPG_RATING_tvpgG = 'tvpgG';
  
  public const TVPG_RATING_tvpgPg = 'tvpgPg';
  
  public const TVPG_RATING_pg14 = 'pg14';
  
  public const TVPG_RATING_tvpgMa = 'tvpgMa';
  public const TVPG_RATING_tvpgUnrated = 'tvpgUnrated';
  public const YT_RATING_ytUnspecified = 'ytUnspecified';
  public const YT_RATING_ytAgeRestricted = 'ytAgeRestricted';
  protected $collection_key = 'fpbRatingReasons';
  
  public $acbRating;
  
  public $agcomRating;
  
  public $anatelRating;
  
  public $bbfcRating;
  
  public $bfvcRating;
  
  public $bmukkRating;
  
  public $catvRating;
  
  public $catvfrRating;
  
  public $cbfcRating;
  
  public $cccRating;
  
  public $cceRating;
  
  public $chfilmRating;
  
  public $chvrsRating;
  
  public $cicfRating;
  
  public $cnaRating;
  
  public $cncRating;
  
  public $csaRating;
  
  public $cscfRating;
  
  public $czfilmRating;
  
  public $djctqRating;
  
  public $djctqRatingReasons;
  
  public $ecbmctRating;
  
  public $eefilmRating;
  
  public $egfilmRating;
  
  public $eirinRating;
  
  public $fcbmRating;
  
  public $fcoRating;
  
  public $fmocRating;
  
  public $fpbRating;
  
  public $fpbRatingReasons;
  
  public $fskRating;
  
  public $grfilmRating;
  
  public $icaaRating;
  
  public $ifcoRating;
  
  public $ilfilmRating;
  
  public $incaaRating;
  
  public $kfcbRating;
  
  public $kijkwijzerRating;
  
  public $kmrbRating;
  
  public $lsfRating;
  
  public $mccaaRating;
  
  public $mccypRating;
  
  public $mcstRating;
  
  public $mdaRating;
  
  public $medietilsynetRating;
  
  public $mekuRating;
  
  public $menaMpaaRating;
  
  public $mibacRating;
  
  public $mocRating;
  
  public $moctwRating;
  
  public $mpaaRating;
  
  public $mpaatRating;
  
  public $mtrcbRating;
  
  public $nbcRating;
  
  public $nbcplRating;
  
  public $nfrcRating;
  
  public $nfvcbRating;
  
  public $nkclvRating;
  
  public $nmcRating;
  
  public $oflcRating;
  
  public $pefilmRating;
  
  public $rcnofRating;
  
  public $resorteviolenciaRating;
  
  public $rtcRating;
  
  public $rteRating;
  
  public $russiaRating;
  
  public $skfilmRating;
  
  public $smaisRating;
  
  public $smsaRating;
  
  public $tvpgRating;
  
  public $ytRating;

  
  public function setAcbRating($acbRating)
  {
    $this->acbRating = $acbRating;
  }
  
  public function getAcbRating()
  {
    return $this->acbRating;
  }
  
  public function setAgcomRating($agcomRating)
  {
    $this->agcomRating = $agcomRating;
  }
  
  public function getAgcomRating()
  {
    return $this->agcomRating;
  }
  
  public function setAnatelRating($anatelRating)
  {
    $this->anatelRating = $anatelRating;
  }
  
  public function getAnatelRating()
  {
    return $this->anatelRating;
  }
  
  public function setBbfcRating($bbfcRating)
  {
    $this->bbfcRating = $bbfcRating;
  }
  
  public function getBbfcRating()
  {
    return $this->bbfcRating;
  }
  
  public function setBfvcRating($bfvcRating)
  {
    $this->bfvcRating = $bfvcRating;
  }
  
  public function getBfvcRating()
  {
    return $this->bfvcRating;
  }
  
  public function setBmukkRating($bmukkRating)
  {
    $this->bmukkRating = $bmukkRating;
  }
  
  public function getBmukkRating()
  {
    return $this->bmukkRating;
  }
  
  public function setCatvRating($catvRating)
  {
    $this->catvRating = $catvRating;
  }
  
  public function getCatvRating()
  {
    return $this->catvRating;
  }
  
  public function setCatvfrRating($catvfrRating)
  {
    $this->catvfrRating = $catvfrRating;
  }
  
  public function getCatvfrRating()
  {
    return $this->catvfrRating;
  }
  
  public function setCbfcRating($cbfcRating)
  {
    $this->cbfcRating = $cbfcRating;
  }
  
  public function getCbfcRating()
  {
    return $this->cbfcRating;
  }
  
  public function setCccRating($cccRating)
  {
    $this->cccRating = $cccRating;
  }
  
  public function getCccRating()
  {
    return $this->cccRating;
  }
  
  public function setCceRating($cceRating)
  {
    $this->cceRating = $cceRating;
  }
  
  public function getCceRating()
  {
    return $this->cceRating;
  }
  
  public function setChfilmRating($chfilmRating)
  {
    $this->chfilmRating = $chfilmRating;
  }
  
  public function getChfilmRating()
  {
    return $this->chfilmRating;
  }
  
  public function setChvrsRating($chvrsRating)
  {
    $this->chvrsRating = $chvrsRating;
  }
  
  public function getChvrsRating()
  {
    return $this->chvrsRating;
  }
  
  public function setCicfRating($cicfRating)
  {
    $this->cicfRating = $cicfRating;
  }
  
  public function getCicfRating()
  {
    return $this->cicfRating;
  }
  
  public function setCnaRating($cnaRating)
  {
    $this->cnaRating = $cnaRating;
  }
  
  public function getCnaRating()
  {
    return $this->cnaRating;
  }
  
  public function setCncRating($cncRating)
  {
    $this->cncRating = $cncRating;
  }
  
  public function getCncRating()
  {
    return $this->cncRating;
  }
  
  public function setCsaRating($csaRating)
  {
    $this->csaRating = $csaRating;
  }
  
  public function getCsaRating()
  {
    return $this->csaRating;
  }
  
  public function setCscfRating($cscfRating)
  {
    $this->cscfRating = $cscfRating;
  }
  
  public function getCscfRating()
  {
    return $this->cscfRating;
  }
  
  public function setCzfilmRating($czfilmRating)
  {
    $this->czfilmRating = $czfilmRating;
  }
  
  public function getCzfilmRating()
  {
    return $this->czfilmRating;
  }
  
  public function setDjctqRating($djctqRating)
  {
    $this->djctqRating = $djctqRating;
  }
  
  public function getDjctqRating()
  {
    return $this->djctqRating;
  }
  
  public function setDjctqRatingReasons($djctqRatingReasons)
  {
    $this->djctqRatingReasons = $djctqRatingReasons;
  }
  
  public function getDjctqRatingReasons()
  {
    return $this->djctqRatingReasons;
  }
  
  public function setEcbmctRating($ecbmctRating)
  {
    $this->ecbmctRating = $ecbmctRating;
  }
  
  public function getEcbmctRating()
  {
    return $this->ecbmctRating;
  }
  
  public function setEefilmRating($eefilmRating)
  {
    $this->eefilmRating = $eefilmRating;
  }
  
  public function getEefilmRating()
  {
    return $this->eefilmRating;
  }
  
  public function setEgfilmRating($egfilmRating)
  {
    $this->egfilmRating = $egfilmRating;
  }
  
  public function getEgfilmRating()
  {
    return $this->egfilmRating;
  }
  
  public function setEirinRating($eirinRating)
  {
    $this->eirinRating = $eirinRating;
  }
  
  public function getEirinRating()
  {
    return $this->eirinRating;
  }
  
  public function setFcbmRating($fcbmRating)
  {
    $this->fcbmRating = $fcbmRating;
  }
  
  public function getFcbmRating()
  {
    return $this->fcbmRating;
  }
  
  public function setFcoRating($fcoRating)
  {
    $this->fcoRating = $fcoRating;
  }
  
  public function getFcoRating()
  {
    return $this->fcoRating;
  }
  
  public function setFmocRating($fmocRating)
  {
    $this->fmocRating = $fmocRating;
  }
  
  public function getFmocRating()
  {
    return $this->fmocRating;
  }
  
  public function setFpbRating($fpbRating)
  {
    $this->fpbRating = $fpbRating;
  }
  
  public function getFpbRating()
  {
    return $this->fpbRating;
  }
  
  public function setFpbRatingReasons($fpbRatingReasons)
  {
    $this->fpbRatingReasons = $fpbRatingReasons;
  }
  
  public function getFpbRatingReasons()
  {
    return $this->fpbRatingReasons;
  }
  
  public function setFskRating($fskRating)
  {
    $this->fskRating = $fskRating;
  }
  
  public function getFskRating()
  {
    return $this->fskRating;
  }
  
  public function setGrfilmRating($grfilmRating)
  {
    $this->grfilmRating = $grfilmRating;
  }
  
  public function getGrfilmRating()
  {
    return $this->grfilmRating;
  }
  
  public function setIcaaRating($icaaRating)
  {
    $this->icaaRating = $icaaRating;
  }
  
  public function getIcaaRating()
  {
    return $this->icaaRating;
  }
  
  public function setIfcoRating($ifcoRating)
  {
    $this->ifcoRating = $ifcoRating;
  }
  
  public function getIfcoRating()
  {
    return $this->ifcoRating;
  }
  
  public function setIlfilmRating($ilfilmRating)
  {
    $this->ilfilmRating = $ilfilmRating;
  }
  
  public function getIlfilmRating()
  {
    return $this->ilfilmRating;
  }
  
  public function setIncaaRating($incaaRating)
  {
    $this->incaaRating = $incaaRating;
  }
  
  public function getIncaaRating()
  {
    return $this->incaaRating;
  }
  
  public function setKfcbRating($kfcbRating)
  {
    $this->kfcbRating = $kfcbRating;
  }
  
  public function getKfcbRating()
  {
    return $this->kfcbRating;
  }
  
  public function setKijkwijzerRating($kijkwijzerRating)
  {
    $this->kijkwijzerRating = $kijkwijzerRating;
  }
  
  public function getKijkwijzerRating()
  {
    return $this->kijkwijzerRating;
  }
  
  public function setKmrbRating($kmrbRating)
  {
    $this->kmrbRating = $kmrbRating;
  }
  
  public function getKmrbRating()
  {
    return $this->kmrbRating;
  }
  
  public function setLsfRating($lsfRating)
  {
    $this->lsfRating = $lsfRating;
  }
  
  public function getLsfRating()
  {
    return $this->lsfRating;
  }
  
  public function setMccaaRating($mccaaRating)
  {
    $this->mccaaRating = $mccaaRating;
  }
  
  public function getMccaaRating()
  {
    return $this->mccaaRating;
  }
  
  public function setMccypRating($mccypRating)
  {
    $this->mccypRating = $mccypRating;
  }
  
  public function getMccypRating()
  {
    return $this->mccypRating;
  }
  
  public function setMcstRating($mcstRating)
  {
    $this->mcstRating = $mcstRating;
  }
  
  public function getMcstRating()
  {
    return $this->mcstRating;
  }
  
  public function setMdaRating($mdaRating)
  {
    $this->mdaRating = $mdaRating;
  }
  
  public function getMdaRating()
  {
    return $this->mdaRating;
  }
  
  public function setMedietilsynetRating($medietilsynetRating)
  {
    $this->medietilsynetRating = $medietilsynetRating;
  }
  
  public function getMedietilsynetRating()
  {
    return $this->medietilsynetRating;
  }
  
  public function setMekuRating($mekuRating)
  {
    $this->mekuRating = $mekuRating;
  }
  
  public function getMekuRating()
  {
    return $this->mekuRating;
  }
  
  public function setMenaMpaaRating($menaMpaaRating)
  {
    $this->menaMpaaRating = $menaMpaaRating;
  }
  
  public function getMenaMpaaRating()
  {
    return $this->menaMpaaRating;
  }
  
  public function setMibacRating($mibacRating)
  {
    $this->mibacRating = $mibacRating;
  }
  
  public function getMibacRating()
  {
    return $this->mibacRating;
  }
  
  public function setMocRating($mocRating)
  {
    $this->mocRating = $mocRating;
  }
  
  public function getMocRating()
  {
    return $this->mocRating;
  }
  
  public function setMoctwRating($moctwRating)
  {
    $this->moctwRating = $moctwRating;
  }
  
  public function getMoctwRating()
  {
    return $this->moctwRating;
  }
  
  public function setMpaaRating($mpaaRating)
  {
    $this->mpaaRating = $mpaaRating;
  }
  
  public function getMpaaRating()
  {
    return $this->mpaaRating;
  }
  
  public function setMpaatRating($mpaatRating)
  {
    $this->mpaatRating = $mpaatRating;
  }
  
  public function getMpaatRating()
  {
    return $this->mpaatRating;
  }
  
  public function setMtrcbRating($mtrcbRating)
  {
    $this->mtrcbRating = $mtrcbRating;
  }
  
  public function getMtrcbRating()
  {
    return $this->mtrcbRating;
  }
  
  public function setNbcRating($nbcRating)
  {
    $this->nbcRating = $nbcRating;
  }
  
  public function getNbcRating()
  {
    return $this->nbcRating;
  }
  
  public function setNbcplRating($nbcplRating)
  {
    $this->nbcplRating = $nbcplRating;
  }
  
  public function getNbcplRating()
  {
    return $this->nbcplRating;
  }
  
  public function setNfrcRating($nfrcRating)
  {
    $this->nfrcRating = $nfrcRating;
  }
  
  public function getNfrcRating()
  {
    return $this->nfrcRating;
  }
  
  public function setNfvcbRating($nfvcbRating)
  {
    $this->nfvcbRating = $nfvcbRating;
  }
  
  public function getNfvcbRating()
  {
    return $this->nfvcbRating;
  }
  
  public function setNkclvRating($nkclvRating)
  {
    $this->nkclvRating = $nkclvRating;
  }
  
  public function getNkclvRating()
  {
    return $this->nkclvRating;
  }
  
  public function setNmcRating($nmcRating)
  {
    $this->nmcRating = $nmcRating;
  }
  
  public function getNmcRating()
  {
    return $this->nmcRating;
  }
  
  public function setOflcRating($oflcRating)
  {
    $this->oflcRating = $oflcRating;
  }
  
  public function getOflcRating()
  {
    return $this->oflcRating;
  }
  
  public function setPefilmRating($pefilmRating)
  {
    $this->pefilmRating = $pefilmRating;
  }
  
  public function getPefilmRating()
  {
    return $this->pefilmRating;
  }
  
  public function setRcnofRating($rcnofRating)
  {
    $this->rcnofRating = $rcnofRating;
  }
  
  public function getRcnofRating()
  {
    return $this->rcnofRating;
  }
  
  public function setResorteviolenciaRating($resorteviolenciaRating)
  {
    $this->resorteviolenciaRating = $resorteviolenciaRating;
  }
  
  public function getResorteviolenciaRating()
  {
    return $this->resorteviolenciaRating;
  }
  
  public function setRtcRating($rtcRating)
  {
    $this->rtcRating = $rtcRating;
  }
  
  public function getRtcRating()
  {
    return $this->rtcRating;
  }
  
  public function setRteRating($rteRating)
  {
    $this->rteRating = $rteRating;
  }
  
  public function getRteRating()
  {
    return $this->rteRating;
  }
  
  public function setRussiaRating($russiaRating)
  {
    $this->russiaRating = $russiaRating;
  }
  
  public function getRussiaRating()
  {
    return $this->russiaRating;
  }
  
  public function setSkfilmRating($skfilmRating)
  {
    $this->skfilmRating = $skfilmRating;
  }
  
  public function getSkfilmRating()
  {
    return $this->skfilmRating;
  }
  
  public function setSmaisRating($smaisRating)
  {
    $this->smaisRating = $smaisRating;
  }
  
  public function getSmaisRating()
  {
    return $this->smaisRating;
  }
  
  public function setSmsaRating($smsaRating)
  {
    $this->smsaRating = $smsaRating;
  }
  
  public function getSmsaRating()
  {
    return $this->smsaRating;
  }
  
  public function setTvpgRating($tvpgRating)
  {
    $this->tvpgRating = $tvpgRating;
  }
  
  public function getTvpgRating()
  {
    return $this->tvpgRating;
  }
  
  public function setYtRating($ytRating)
  {
    $this->ytRating = $ytRating;
  }
  
  public function getYtRating()
  {
    return $this->ytRating;
  }
}


class_alias(ContentRating::class, 'Google_Service_YouTube_ContentRating');
