<?php

/**
 * 支付宝分期前置营销接口 - 示例
 *
 * @author sdk-generator
 * @Description
 */
namespace BsPayDemo;

// 1. 资源及配置加载
require_once dirname(__FILE__) . "/loader.php";
require_once  dirname(__FILE__). "/../BsPaySdk/request/V3MarketingPreQueryRequest.php";

use BsPaySdk\core\BsPayClient;
use BsPaySdk\request\V3MarketingPreQueryRequest;

// 2.组装请求参数
$request = new V3MarketingPreQueryRequest();
// 汇付商户号
$request->setHuifuId("6666000107958010");
// 请求日期
$request->setReqDate(date("Ymd"));
// 请求流水号
$request->setReqSeqId(date("YmdHis").mt_rand());
// 订单金额
$request->setTransAmt("0.23");
// 二级商户号
$request->setSubMerId("A172548246289137921");
// 支付宝用户ID
$request->setBuyerId("230324");

// 设置非必填字段
$extendInfoMap = getExtendInfos();
$request->setExtendInfo($extendInfoMap);

// 3. 发起API调用
$client = new BsPayClient();
$result = $client->postRequest($request);
$respData = $result->getRspDatas();
if (!$result || $result->isError()) {  //失败处理
    var_dump($result -> getErrorInfo());
} else {    //成功处理
    var_dump($result);
}

/**
 * 非必填字段
 *
 */
function getExtendInfos() {
    // 设置非必填字段
    $extendInfoMap = array();
    return $extendInfoMap;
}


