/**
 *
 * @param time 倒计时时间
 * @param id  点击的ID
 * @param mid 显示倒计时的ID
 */
function setAccessTime(time,id,mid) {
    $(id).hide();
    $(mid).text("重发"+(time--)+'秒').show();
    var cc = setInterval(function () {
        $(mid).text("重发"+(time--)+'秒');
        if(time==0){
            $(mid).hide();
            $(id).show();
            clearInterval(cc);
        }
    },1000);
}

/**
 * @param mobile 手机号
 * @param url 请求地址
 * @param event 事件
 * @param code 滑动验证码
 */
function get_sms_code(mobile,url,event,code=null) {
    $.post(url,{mobile:mobile,event:event,code:code},function (r) {
        if(r.code=='0'){
            layer.msg(r.msg,{icon:5});
        }else{
            layer.msg(r.msg,{icon:6});
            setAccessTime(60,"#get_sms_code","#get_sms_codes");
        }
    })
}

/**
 * @param mobile 手机号
 * @param url 请求地址
 * @param event 事件
 * @param code 滑动验证码
 */
function get_sms_code1(mobile,url,event,code=null) {
    $.post(url,{mobile:mobile,event:event,code:code},function (r) {
        if(r.code=='0'){
            layer.msg(r.msg,{icon:5});
        }else{
            layer.msg(r.msg,{icon:6});
            setAccessTime(60,"#get_sms_code1","#get_sms_code1s");
        }
    })
}