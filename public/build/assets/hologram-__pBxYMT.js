var e=e=>e<.5?4*e*e*e:1-(-2*e+2)**3/2;function t(e,t,n){let r=e.createShader(t);if(e.shaderSource(r,n),e.compileShader(r),!e.getShaderParameter(r,e.COMPILE_STATUS))throw Error(e.getShaderInfoLog(r));return r}function n(e){let t=Math.max(1,Math.round(240*e.naturalHeight/e.naturalWidth)),n=document.createElement(`canvas`);n.width=240,n.height=t;let r=n.getContext(`2d`,{willReadFrequently:!0});r.drawImage(e,0,0,240,t);let i=r.getImageData(0,0,240,t).data,a=(e,t)=>{let n=(t*240+e)*4;return[i[n],i[n+1],i[n+2],i[n+3]]},o=a(0,0),s=e=>e[3]<20||Math.abs(e[0]-o[0])+Math.abs(e[1]-o[1])+Math.abs(e[2]-o[2])<36,c=e=>{for(let n=0;n<t;n+=2)if(!s(a(e,n)))return!1;return!0},l=e=>{for(let t=0;t<240;t+=2)if(!s(a(t,e)))return!1;return!0},u=0,d=239,f=0,p=t-1;for(;u<d&&c(u);)u++;for(;d>u&&c(d);)d--;for(;f<p&&l(f);)f++;for(;p>f&&l(p);)p--;if(d-u<72||p-f<t*.3)return{x:0,y:0,w:e.naturalWidth,h:e.naturalHeight};let m=e.naturalWidth/240,h=e.naturalHeight/t;return{x:u*m,y:f*h,w:(d-u+1)*m,h:(p-f+1)*h}}function r(r){let i=r.querySelector(`[data-holo]`),a=[...r.querySelectorAll(`[data-slide] img`)].map(e=>e.currentSrc||e.src);if(!i||!a.length)return null;let o=i.getContext(`webgl`,{antialias:!1,alpha:!0,premultipliedAlpha:!0,powerPreference:`low-power`});if(!o)return null;let s=o.createProgram();if(o.attachShader(s,t(o,o.VERTEX_SHADER,`
attribute vec2 aGrid;      // grid position, -0.5..0.5
attribute vec4 aCol;       // photo colour + alpha (0 outside the photo)
attribute vec3 aSphere;    // position on the sphere
attribute float aRnd;
uniform vec2 uSize;        // photo size in world units
uniform float uDepth, uTime, uMorph, uAspect, uPx, uCam, uOffset;
uniform vec2 uRot;
varying vec4 vCol;

vec3 rotY(vec3 p, float a) { float c = cos(a), s = sin(a); return vec3(c * p.x + s * p.z, p.y, -s * p.x + c * p.z); }
vec3 rotX(vec3 p, float a) { float c = cos(a), s = sin(a); return vec3(p.x, c * p.y - s * p.z, s * p.y + c * p.z); }

void main() {
    float lum = dot(aCol.rgb, vec3(0.299, 0.587, 0.114));
    vec3 img = vec3(aGrid * uSize, (lum - 0.5) * uDepth);
    img.z += 0.035 * sin(img.x * 3.0 + uTime * 1.1) * cos(img.y * 2.4 + uTime * 0.7);

    vec3 sph = rotY(aSphere, uTime * 0.25);
    float m = smoothstep(0.0, 1.0, clamp(uMorph * 1.25 - aRnd * 0.25, 0.0, 1.0));
    vec3 p = mix(img, sph, m);
    float fly = sin(m * 3.14159);
    p += fly * 0.22 * vec3(sin(aRnd * 41.0 + uTime), cos(aRnd * 29.0 + uTime * 1.3), sin(aRnd * 17.0 + uTime * 0.8));

    p = rotX(rotY(p, uRot.x), uRot.y);
    float k = uCam / (uCam - p.z);
    gl_Position = vec4((p.x * k + uOffset) / uAspect, p.y * k, 0.0, 1.0);
    gl_PointSize = uPx * k * mix(1.0, 0.75, m);

    // Hologram tint: photo colour pulled toward blue/cyan, with a scan band sweeping down.
    vec3 holo = mix(vec3(0.35, 0.30, 0.95), vec3(0.30, 0.95, 1.0), smoothstep(0.15, 0.85, lum));
    vec3 photo = mix(aCol.rgb, holo, 0.38) * (0.75 + 0.8 * lum);
    vec3 dots = mix(mix(vec3(0.55, 0.42, 1.0), vec3(0.25, 0.85, 0.85), step(0.5, fract(aRnd * 7.0))), vec3(0.35, 0.6, 1.0), step(0.8, aRnd));
    float sweep = mod(uTime * 0.35, 2.6) - 1.3;
    float band = exp(-pow((img.y / max(uSize.y, 0.001) * 2.0 + sweep) * 6.0, 2.0)) * (1.0 - m);
    float flicker = 0.92 + 0.08 * sin(uTime * 9.0 + aRnd * 60.0);
    vCol = vec4((mix(photo, dots, m) + band * 0.5) * flicker, mix(aCol.a, 1.0, m));
}`)),o.attachShader(s,t(o,o.FRAGMENT_SHADER,`
precision mediump float;
varying vec4 vCol;
void main() {
    float d = length(gl_PointCoord - 0.5);
    float a = smoothstep(0.5, 0.2, d) * vCol.a;
    if (a < 0.01) discard;
    gl_FragColor = vec4(vCol.rgb * a, a);
}`)),o.linkProgram(s),!o.getProgramParameter(s,o.LINK_STATUS))return null;o.useProgram(s);let c=window.innerWidth<1024?170:260,l=0,u=0,d=16/9,f=-1,p={};for(let e of[`uSize`,`uDepth`,`uTime`,`uMorph`,`uAspect`,`uPx`,`uCam`,`uRot`,`uOffset`])p[e]=o.getUniformLocation(s,e);let m=(e,t,n)=>{let r=o.createBuffer();o.bindBuffer(o.ARRAY_BUFFER,r),o.bufferData(o.ARRAY_BUFFER,t,o.STATIC_DRAW);let i=o.getAttribLocation(s,e);o.enableVertexAttribArray(i),o.vertexAttribPointer(i,n,o.FLOAT,!1,0,0)},h=e=>{d=Math.min(Math.max(e,1),3),l=Math.round(c/d),u=c*l;let t=new Float32Array(u*2),n=new Float32Array(u*3),r=new Float32Array(u),i=Math.PI*(3-Math.sqrt(5));for(let e=0;e<u;e++){let a=e%c,o=Math.floor(e/c);t[e*2]=(a+.5)/c-.5,t[e*2+1]=.5-(o+.5)/l;let s=e*7919%u,d=1-s/(u-1)*2,f=Math.sqrt(1-d*d),p=i*s;n[e*3]=Math.cos(p)*f*.8,n[e*3+1]=d*.8,n[e*3+2]=Math.sin(p)*f*.8;let m=Math.sin(e*12.9898)*43758.5453;r[e]=m-Math.floor(m)}m(`aGrid`,t,2),m(`aSphere`,n,3),m(`aRnd`,r,1),f=o.getAttribLocation(s,`aCol`),o.enableVertexAttribArray(f),g.width=c,g.height=l},g=document.createElement(`canvas`),_=g.getContext(`2d`,{willReadFrequently:!0}),v=a.map(()=>null),y=async e=>{if(v[e])return v[e];let t=await function(e){return new Promise((t,n)=>{let r=new Image;r.decoding=`async`,r.onload=()=>t(r),r.onerror=n,r.src=e})}(a[e]),r=n(t),i=r.w/r.h;u||h(i);let s=c,f=l;i>d?f=c/i:s=l*i,_.clearRect(0,0,c,l),_.drawImage(t,r.x,r.y,r.w,r.h,(c-s)/2,(l-f)/2,s,f);let p=_.getImageData(0,0,c,l).data,m=new Float32Array(u*4);for(let e=0;e<u*4;e++)m[e]=p[e]/255;let g=o.createBuffer();return o.bindBuffer(o.ARRAY_BUFFER,g),o.bufferData(o.ARRAY_BUFFER,m,o.STATIC_DRAW),v[e]={buf:g},v[e]};o.disable(o.DEPTH_TEST),o.enable(o.BLEND),o.blendFunc(o.ONE,o.ONE_MINUS_SRC_ALPHA);let b=1,x=0,S=0,C=()=>{let e=Math.min(window.devicePixelRatio||1,2);x=i.clientWidth,S=i.clientHeight,i.width=Math.max(1,Math.round(x*e)),i.height=Math.max(1,Math.round(S*e)),o.viewport(0,0,i.width,i.height),b=x/Math.max(S,1)};C(),window.addEventListener(`resize`,C);let w={x:0,y:0,tx:0,ty:0};r.addEventListener(`pointermove`,e=>{let t=r.getBoundingClientRect();w.tx=((e.clientX-t.left)/t.width-.5)*.7,w.ty=((e.clientY-t.top)/t.height-.5)*.35}),r.addEventListener(`pointerleave`,()=>{w.tx=0,w.ty=0});let T=null,E=1,D=null,O=0,k=(e,t,n)=>{D={from:E,to:e,start:performance.now(),dur:t,then:n}},A=async e=>{O=e;let t=await y(e).catch(()=>null);if(!t||O!==e)return;let n=()=>{T=t,k(0,1500)};T?k(1,900,n):n()},j=!0,M=0,N=!0,P=performance.now(),F=t=>{if(M=0,!j)return;if(D){let n=Math.min(1,(t-D.start)/D.dur);if(E=D.from+(D.to-D.from)*e(n),n>=1){let e=D.then;D=null,e?.()}}w.x+=(w.tx-w.x)*.05,w.y+=(w.ty-w.y)*.05;let n=(t-P)/1e3,r=x>=1024,a=r?b*.4:0,s=r?1.35:1.2,l=s*d,m=b*2*(r?.46:.92);l>m&&(l=m,s=l/d),o.clearColor(0,0,0,0),o.clear(o.COLOR_BUFFER_BIT),T&&(o.bindBuffer(o.ARRAY_BUFFER,T.buf),o.vertexAttribPointer(f,4,o.FLOAT,!1,0,0),o.uniform2f(p.uSize,l,s),o.uniform1f(p.uDepth,s*.28),o.uniform1f(p.uTime,n),o.uniform1f(p.uMorph,E),o.uniform1f(p.uAspect,b),o.uniform1f(p.uOffset,a),o.uniform1f(p.uCam,5),o.uniform1f(p.uPx,l/c*(i.height/2)*1.6),o.uniform2f(p.uRot,(r?-.28:0)+w.x+Math.sin(n*.3)*.1,.06+w.y+Math.sin(n*.21)*.04),o.drawArrays(o.POINTS,0,u)),N&&!document.hidden&&(M=requestAnimationFrame(F))},I=()=>{!M&&j&&N&&!document.hidden&&(M=requestAnimationFrame(F))};return new IntersectionObserver(([e])=>{N=e.isIntersecting,I()}).observe(r),document.addEventListener(`visibilitychange`,I),r.addEventListener(`slide`,e=>A(e.detail.index)),A(0),I(),{stop(){j=!1,M&&cancelAnimationFrame(M),M=0},start(){j=!0,I()}}}export{r as startHologram};