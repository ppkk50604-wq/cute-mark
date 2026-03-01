<html lang="en" translate="no">


<head>
    <meta charset="UTF-8">
    <link id="linkicon" rel="icon" href="/favicon.ico">
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no,viewport-fit=cover">
    <!-- <meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=0,viewport-fit=cover"> -->
    <title>EDTCHAIN</title>
    <style>
        .loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .loading .loading-icon {
            width: 21.333333vw;
            height: 21.333333vw;
            border-radius: 50%;
            border: 2.133333vw solid rgba(255, 255, 255, 0.5);
            border-top-color: #644FDC;
            animation: spin 1s infinite linear;
        }

        .loading .loading-text {
            font-size: 5.866667vw;
            font-weight: bold;
            padding-top: 5.333333vw;
            color: #644FDC;
            text-align: center;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }
    </style>
    <link rel="stylesheet" href="{{asset ('chain/invite/t/c/font_3930843_jf1r6xc7ykf.css')}}">

    <link rel="stylesheet" href="{{asset ('chain/invite/app/index.a45326d5.css')}}">


    <link rel="stylesheet" href="{{asset ('chain/invite/app/MainView.5d124e0f.css')}}">
  
    <link rel="stylesheet" href="{{asset ('chain/invite/app/NoticePop.227056f2.css')}}">
    <style>
        :root {
            --balloon-border-radius: 2px;
            --balloon-color: rgba(16, 16, 16, 0.95);
            --balloon-text-color: #fff;
            --balloon-font-size: 12px;
            --balloon-move: 4px;
        }

        button[aria-label][data-balloon-pos] {
            overflow: visible;
        }

        [aria-label][data-balloon-pos] {
            position: relative;
            cursor: pointer;
        }

        [aria-label][data-balloon-pos]:after {
            opacity: 0;
            pointer-events: none;
            transition: all 0.18s ease-out 0.18s;
            text-indent: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
            font-weight: normal;
            font-style: normal;
            text-shadow: none;
            font-size: 12px;
            font-size: var(--balloon-font-size);
            background: rgba(16, 16, 16, 0.95);
            background: var(--balloon-color);
            border-radius: 2px;
            color: #fff;
            color: var(--balloon-text-color);
            border-radius: 2px;
            border-radius: var(--balloon-border-radius);
            content: attr(aria-label);
            padding: .5em 1em;
            position: absolute;
            white-space: nowrap;
            z-index: 10;
        }

        [aria-label][data-balloon-pos]:before {
            width: 0;
            height: 0;
            border: 5px solid transparent;
            border-top-color: rgba(16, 16, 16, 0.95);
            border-top-color: var(--balloon-color);
            opacity: 0;
            pointer-events: none;
            transition: all 0.18s ease-out 0.18s;
            content: "";
            position: absolute;
            z-index: 10;
        }

        [aria-label][data-balloon-pos]:hover:before,
        [aria-label][data-balloon-pos]:hover:after,
        [aria-label][data-balloon-pos][data-balloon-visible]:before,
        [aria-label][data-balloon-pos][data-balloon-visible]:after,
        [aria-label][data-balloon-pos]:not([data-balloon-nofocus]):focus:before,
        [aria-label][data-balloon-pos]:not([data-balloon-nofocus]):focus:after {
            opacity: 1;
            pointer-events: none;
        }

        [aria-label][data-balloon-pos].font-awesome:after {
            font-family: FontAwesome, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }

        [aria-label][data-balloon-pos][data-balloon-break]:after {
            white-space: pre;
        }

        [aria-label][data-balloon-pos][data-balloon-break][data-balloon-length]:after {
            white-space: pre-line;
            word-break: break-word;
        }

        [aria-label][data-balloon-pos][data-balloon-blunt]:before,
        [aria-label][data-balloon-pos][data-balloon-blunt]:after {
            transition: none;
        }

        [aria-label][data-balloon-pos][data-balloon-pos="up"]:hover:after,
        [aria-label][data-balloon-pos][data-balloon-pos="up"][data-balloon-visible]:after,
        [aria-label][data-balloon-pos][data-balloon-pos="down"]:hover:after,
        [aria-label][data-balloon-pos][data-balloon-pos="down"][data-balloon-visible]:after {
            transform: translate(-50%, 0);
        }

        [aria-label][data-balloon-pos][data-balloon-pos="up"]:hover:before,
        [aria-label][data-balloon-pos][data-balloon-pos="up"][data-balloon-visible]:before,
        [aria-label][data-balloon-pos][data-balloon-pos="down"]:hover:before,
        [aria-label][data-balloon-pos][data-balloon-pos="down"][data-balloon-visible]:before {
            transform: translate(-50%, 0);
        }

        [aria-label][data-balloon-pos][data-balloon-pos*="-left"]:after {
            left: 0;
        }

        [aria-label][data-balloon-pos][data-balloon-pos*="-left"]:before {
            left: 5px;
        }

        [aria-label][data-balloon-pos][data-balloon-pos*="-right"]:after {
            right: 0;
        }

        [aria-label][data-balloon-pos][data-balloon-pos*="-right"]:before {
            right: 5px;
        }

        [aria-label][data-balloon-pos][data-balloon-po*="-left"]:hover:after,
        [aria-label][data-balloon-pos][data-balloon-po*="-left"][data-balloon-visible]:after,
        [aria-label][data-balloon-pos][data-balloon-pos*="-right"]:hover:after,
        [aria-label][data-balloon-pos][data-balloon-pos*="-right"][data-balloon-visible]:after {
            transform: translate(0, 0);
        }

        [aria-label][data-balloon-pos][data-balloon-po*="-left"]:hover:before,
        [aria-label][data-balloon-pos][data-balloon-po*="-left"][data-balloon-visible]:before,
        [aria-label][data-balloon-pos][data-balloon-pos*="-right"]:hover:before,
        [aria-label][data-balloon-pos][data-balloon-pos*="-right"][data-balloon-visible]:before {
            transform: translate(0, 0);
        }

        [aria-label][data-balloon-pos][data-balloon-pos^="up"]:before,
        [aria-label][data-balloon-pos][data-balloon-pos^="up"]:after {
            bottom: 100%;
            transform-origin: top;
            transform: translate(0, 4px);
            transform: translate(0, var(--balloon-move));
        }

        [aria-label][data-balloon-pos][data-balloon-pos^="up"]:after {
            margin-bottom: 10px;
        }

        [aria-label][data-balloon-pos][data-balloon-pos="up"]:before,
        [aria-label][data-balloon-pos][data-balloon-pos="up"]:after {
            left: 50%;
            transform: translate(-50%, 4px);
            transform: translate(-50%, var(--balloon-move));
        }

        [aria-label][data-balloon-pos][data-balloon-pos^="down"]:before,
        [aria-label][data-balloon-pos][data-balloon-pos^="down"]:after {
            top: 100%;
            transform: translate(0, calc(4px * -1));
            transform: translate(0, calc(var(--balloon-move) * -1));
        }

        [aria-label][data-balloon-pos][data-balloon-pos^="down"]:after {
            margin-top: 10px;
        }

        [aria-label][data-balloon-pos][data-balloon-pos^="down"]:before {
            width: 0;
            height: 0;
            border: 5px solid transparent;
            border-bottom-color: rgba(16, 16, 16, 0.95);
            border-bottom-color: var(--balloon-color);
        }

        [aria-label][data-balloon-pos][data-balloon-pos="down"]:after,
        [aria-label][data-balloon-pos][data-balloon-pos="down"]:before {
            left: 50%;
            transform: translate(-50%, calc(4px * -1));
            transform: translate(-50%, calc(var(--balloon-move) * -1));
        }

        [aria-label][data-balloon-pos][data-balloon-pos="left"]:hover:after,
        [aria-label][data-balloon-pos][data-balloon-pos="left"][data-balloon-visible]:after,
        [aria-label][data-balloon-pos][data-balloon-pos="right"]:hover:after,
        [aria-label][data-balloon-pos][data-balloon-pos="right"][data-balloon-visible]:after {
            transform: translate(0, -50%);
        }

        [aria-label][data-balloon-pos][data-balloon-pos="left"]:hover:before,
        [aria-label][data-balloon-pos][data-balloon-pos="left"][data-balloon-visible]:before,
        [aria-label][data-balloon-pos][data-balloon-pos="right"]:hover:before,
        [aria-label][data-balloon-pos][data-balloon-pos="right"][data-balloon-visible]:before {
            transform: translate(0, -50%);
        }

        [aria-label][data-balloon-pos][data-balloon-pos="left"]:after,
        [aria-label][data-balloon-pos][data-balloon-pos="left"]:before {
            right: 100%;
            top: 50%;
            transform: translate(4px, -50%);
            transform: translate(var(--balloon-move), -50%);
        }

        [aria-label][data-balloon-pos][data-balloon-pos="left"]:after {
            margin-right: 10px;
        }

        [aria-label][data-balloon-pos][data-balloon-pos="left"]:before {
            width: 0;
            height: 0;
            border: 5px solid transparent;
            border-left-color: rgba(16, 16, 16, 0.95);
            border-left-color: var(--balloon-color);
        }

        [aria-label][data-balloon-pos][data-balloon-pos="right"]:after,
        [aria-label][data-balloon-pos][data-balloon-pos="right"]:before {
            left: 100%;
            top: 50%;
            transform: translate(calc(4px * -1), -50%);
            transform: translate(calc(var(--balloon-move) * -1), -50%);
        }

        [aria-label][data-balloon-pos][data-balloon-pos="right"]:after {
            margin-left: 10px;
        }

        [aria-label][data-balloon-pos][data-balloon-pos="right"]:before {
            width: 0;
            height: 0;
            border: 5px solid transparent;
            border-right-color: rgba(16, 16, 16, 0.95);
            border-right-color: var(--balloon-color);
        }

        [aria-label][data-balloon-pos][data-balloon-length]:after {
            white-space: normal;
        }

        [aria-label][data-balloon-pos][data-balloon-length="small"]:after {
            width: 80px;
        }

        [aria-label][data-balloon-pos][data-balloon-length="medium"]:after {
            width: 150px;
        }

        [aria-label][data-balloon-pos][data-balloon-length="large"]:after {
            width: 260px;
        }

        [aria-label][data-balloon-pos][data-balloon-length="xlarge"]:after {
            width: 380px;
        }

        @media screen and (max-width: 768px) {
            [aria-label][data-balloon-pos][data-balloon-length="xlarge"]:after {
                width: 90vw;
            }
        }

        [aria-label][data-balloon-pos][data-balloon-length="fit"]:after {
            width: 100%;
        }

        /*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL25vZGVfbW9kdWxlcy8ucG5wbS9iYWxsb29uLWNzc0AxLjIuMC9ub2RlX21vZHVsZXMvYmFsbG9vbi1jc3MvYmFsbG9vbi5jc3MiXSwibmFtZXMiOltdLCJtYXBwaW5ncyI6IkFBQUE7RUFDRSw0QkFBNEI7RUFDNUIsdUNBQXVDO0VBQ3ZDLDBCQUEwQjtFQUMxQix5QkFBeUI7RUFDekIsbUJBQW1CLEVBQUU7O0FBRXZCO0VBQ0UsaUJBQWlCLEVBQUU7O0FBRXJCO0VBQ0Usa0JBQWtCO0VBQ2xCLGVBQWUsRUFBRTtFQUNqQjtJQUNFLFVBQVU7SUFDVixvQkFBb0I7SUFDcEIsb0NBQW9DO0lBQ3BDLGNBQWM7SUFDZCx3SUFBd0k7SUFDeEksbUJBQW1CO0lBQ25CLGtCQUFrQjtJQUNsQixpQkFBaUI7SUFDakIsZUFBbUM7SUFBbkMsbUNBQW1DO0lBQ25DLGtDQUFnQztJQUFoQyxnQ0FBZ0M7SUFDaEMsa0JBQWtCO0lBQ2xCLFdBQWdDO0lBQWhDLGdDQUFnQztJQUNoQyxrQkFBMkM7SUFBM0MsMkNBQTJDO0lBQzNDLHlCQUF5QjtJQUN6QixpQkFBaUI7SUFDakIsa0JBQWtCO0lBQ2xCLG1CQUFtQjtJQUNuQixXQUFXLEVBQUU7RUFDZjtJQUNFLFFBQVE7SUFDUixTQUFTO0lBQ1QsNkJBQTZCO0lBQzdCLHdDQUFzQztJQUF0QyxzQ0FBc0M7SUFDdEMsVUFBVTtJQUNWLG9CQUFvQjtJQUNwQixvQ0FBb0M7SUFDcEMsV0FBVztJQUNYLGtCQUFrQjtJQUNsQixXQUFXLEVBQUU7RUFDZjtJQUNFLFVBQVU7SUFDVixvQkFBb0IsRUFBRTtFQUN4QjtJQUNFLHFKQUFxSixFQUFFO0VBQ3pKO0lBQ0UsZ0JBQWdCLEVBQUU7RUFDcEI7SUFDRSxxQkFBcUI7SUFDckIsc0JBQXNCLEVBQUU7RUFDMUI7SUFDRSxnQkFBZ0IsRUFBRTtFQUNwQjtJQUNFLDZCQUE2QixFQUFFO0VBQ2pDO0lBQ0UsNkJBQTZCLEVBQUU7RUFDakM7SUFDRSxPQUFPLEVBQUU7RUFDWDtJQUNFLFNBQVMsRUFBRTtFQUNiO0lBQ0UsUUFBUSxFQUFFO0VBQ1o7SUFDRSxVQUFVLEVBQUU7RUFDZDtJQUNFLDBCQUEwQixFQUFFO0VBQzlCO0lBQ0UsMEJBQTBCLEVBQUU7RUFDOUI7SUFDRSxZQUFZO0lBQ1oscUJBQXFCO0lBQ3JCLDRCQUE0QztJQUE1Qyw0Q0FBNEMsRUFBRTtFQUNoRDtJQUNFLG1CQUFtQixFQUFFO0VBQ3ZCO0lBQ0UsU0FBUztJQUNULCtCQUErQztJQUEvQywrQ0FBK0MsRUFBRTtFQUNuRDtJQUNFLFNBQVM7SUFDVCx1Q0FBdUQ7SUFBdkQsdURBQXVELEVBQUU7RUFDM0Q7SUFDRSxnQkFBZ0IsRUFBRTtFQUNwQjtJQUNFLFFBQVE7SUFDUixTQUFTO0lBQ1QsNkJBQTZCO0lBQzdCLDJDQUF5QztJQUF6Qyx5Q0FBeUMsRUFBRTtFQUM3QztJQUNFLFNBQVM7SUFDVCwwQ0FBMEQ7SUFBMUQsMERBQTBELEVBQUU7RUFDOUQ7SUFDRSw2QkFBNkIsRUFBRTtFQUNqQztJQUNFLDZCQUE2QixFQUFFO0VBQ2pDO0lBQ0UsV0FBVztJQUNYLFFBQVE7SUFDUiwrQkFBK0M7SUFBL0MsK0NBQStDLEVBQUU7RUFDbkQ7SUFDRSxrQkFBa0IsRUFBRTtFQUN0QjtJQUNFLFFBQVE7SUFDUixTQUFTO0lBQ1QsNkJBQTZCO0lBQzdCLHlDQUF1QztJQUF2Qyx1Q0FBdUMsRUFBRTtFQUMzQztJQUNFLFVBQVU7SUFDVixRQUFRO0lBQ1IsMENBQTBEO0lBQTFELDBEQUEwRCxFQUFFO0VBQzlEO0lBQ0UsaUJBQWlCLEVBQUU7RUFDckI7SUFDRSxRQUFRO0lBQ1IsU0FBUztJQUNULDZCQUE2QjtJQUM3QiwwQ0FBd0M7SUFBeEMsd0NBQXdDLEVBQUU7RUFDNUM7SUFDRSxtQkFBbUIsRUFBRTtFQUN2QjtJQUNFLFdBQVcsRUFBRTtFQUNmO0lBQ0UsWUFBWSxFQUFFO0VBQ2hCO0lBQ0UsWUFBWSxFQUFFO0VBQ2hCO0lBQ0UsWUFBWSxFQUFFO0lBQ2Q7TUFDRTtRQUNFLFdBQVcsRUFBRSxFQUFFO0VBQ3JCO0lBQ0UsV0FBVyxFQUFFIiwic291cmNlc0NvbnRlbnQiOlsiOnJvb3Qge1xuICAtLWJhbGxvb24tYm9yZGVyLXJhZGl1czogMnB4O1xuICAtLWJhbGxvb24tY29sb3I6IHJnYmEoMTYsIDE2LCAxNiwgMC45NSk7XG4gIC0tYmFsbG9vbi10ZXh0LWNvbG9yOiAjZmZmO1xuICAtLWJhbGxvb24tZm9udC1zaXplOiAxMnB4O1xuICAtLWJhbGxvb24tbW92ZTogNHB4OyB9XG5cbmJ1dHRvblthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXSB7XG4gIG92ZXJmbG93OiB2aXNpYmxlOyB9XG5cblthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXSB7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgY3Vyc29yOiBwb2ludGVyOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXTphZnRlciB7XG4gICAgb3BhY2l0eTogMDtcbiAgICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgICB0cmFuc2l0aW9uOiBhbGwgMC4xOHMgZWFzZS1vdXQgMC4xOHM7XG4gICAgdGV4dC1pbmRlbnQ6IDA7XG4gICAgZm9udC1mYW1pbHk6IC1hcHBsZS1zeXN0ZW0sIEJsaW5rTWFjU3lzdGVtRm9udCwgXCJTZWdvZSBVSVwiLCBSb2JvdG8sIE94eWdlbiwgVWJ1bnR1LCBDYW50YXJlbGwsIFwiT3BlbiBTYW5zXCIsIFwiSGVsdmV0aWNhIE5ldWVcIiwgc2Fucy1zZXJpZjtcbiAgICBmb250LXdlaWdodDogbm9ybWFsO1xuICAgIGZvbnQtc3R5bGU6IG5vcm1hbDtcbiAgICB0ZXh0LXNoYWRvdzogbm9uZTtcbiAgICBmb250LXNpemU6IHZhcigtLWJhbGxvb24tZm9udC1zaXplKTtcbiAgICBiYWNrZ3JvdW5kOiB2YXIoLS1iYWxsb29uLWNvbG9yKTtcbiAgICBib3JkZXItcmFkaXVzOiAycHg7XG4gICAgY29sb3I6IHZhcigtLWJhbGxvb24tdGV4dC1jb2xvcik7XG4gICAgYm9yZGVyLXJhZGl1czogdmFyKC0tYmFsbG9vbi1ib3JkZXItcmFkaXVzKTtcbiAgICBjb250ZW50OiBhdHRyKGFyaWEtbGFiZWwpO1xuICAgIHBhZGRpbmc6IC41ZW0gMWVtO1xuICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICB3aGl0ZS1zcGFjZTogbm93cmFwO1xuICAgIHotaW5kZXg6IDEwOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXTpiZWZvcmUge1xuICAgIHdpZHRoOiAwO1xuICAgIGhlaWdodDogMDtcbiAgICBib3JkZXI6IDVweCBzb2xpZCB0cmFuc3BhcmVudDtcbiAgICBib3JkZXItdG9wLWNvbG9yOiB2YXIoLS1iYWxsb29uLWNvbG9yKTtcbiAgICBvcGFjaXR5OiAwO1xuICAgIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICAgIHRyYW5zaXRpb246IGFsbCAwLjE4cyBlYXNlLW91dCAwLjE4cztcbiAgICBjb250ZW50OiBcIlwiO1xuICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICB6LWluZGV4OiAxMDsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc106aG92ZXI6YmVmb3JlLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc106aG92ZXI6YWZ0ZXIsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tdmlzaWJsZV06YmVmb3JlLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXZpc2libGVdOmFmdGVyLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc106bm90KFtkYXRhLWJhbGxvb24tbm9mb2N1c10pOmZvY3VzOmJlZm9yZSwgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdOm5vdChbZGF0YS1iYWxsb29uLW5vZm9jdXNdKTpmb2N1czphZnRlciB7XG4gICAgb3BhY2l0eTogMTtcbiAgICBwb2ludGVyLWV2ZW50czogbm9uZTsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc10uZm9udC1hd2Vzb21lOmFmdGVyIHtcbiAgICBmb250LWZhbWlseTogRm9udEF3ZXNvbWUsIC1hcHBsZS1zeXN0ZW0sIEJsaW5rTWFjU3lzdGVtRm9udCwgJ1NlZ29lIFVJJywgUm9ib3RvLCBPeHlnZW4sIFVidW50dSwgQ2FudGFyZWxsLCAnT3BlbiBTYW5zJywgJ0hlbHZldGljYSBOZXVlJywgc2Fucy1zZXJpZjsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLWJyZWFrXTphZnRlciB7XG4gICAgd2hpdGUtc3BhY2U6IHByZTsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLWJyZWFrXVtkYXRhLWJhbGxvb24tbGVuZ3RoXTphZnRlciB7XG4gICAgd2hpdGUtc3BhY2U6IHByZS1saW5lO1xuICAgIHdvcmQtYnJlYWs6IGJyZWFrLXdvcmQ7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1ibHVudF06YmVmb3JlLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLWJsdW50XTphZnRlciB7XG4gICAgdHJhbnNpdGlvbjogbm9uZTsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cInVwXCJdOmhvdmVyOmFmdGVyLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cInVwXCJdW2RhdGEtYmFsbG9vbi12aXNpYmxlXTphZnRlciwgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3M9XCJkb3duXCJdOmhvdmVyOmFmdGVyLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cImRvd25cIl1bZGF0YS1iYWxsb29uLXZpc2libGVdOmFmdGVyIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgtNTAlLCAwKTsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cInVwXCJdOmhvdmVyOmJlZm9yZSwgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3M9XCJ1cFwiXVtkYXRhLWJhbGxvb24tdmlzaWJsZV06YmVmb3JlLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cImRvd25cIl06aG92ZXI6YmVmb3JlLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cImRvd25cIl1bZGF0YS1iYWxsb29uLXZpc2libGVdOmJlZm9yZSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoLTUwJSwgMCk7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3MqPVwiLWxlZnRcIl06YWZ0ZXIge1xuICAgIGxlZnQ6IDA7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3MqPVwiLWxlZnRcIl06YmVmb3JlIHtcbiAgICBsZWZ0OiA1cHg7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3MqPVwiLXJpZ2h0XCJdOmFmdGVyIHtcbiAgICByaWdodDogMDsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcyo9XCItcmlnaHRcIl06YmVmb3JlIHtcbiAgICByaWdodDogNXB4OyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG8qPVwiLWxlZnRcIl06aG92ZXI6YWZ0ZXIsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG8qPVwiLWxlZnRcIl1bZGF0YS1iYWxsb29uLXZpc2libGVdOmFmdGVyLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcyo9XCItcmlnaHRcIl06aG92ZXI6YWZ0ZXIsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zKj1cIi1yaWdodFwiXVtkYXRhLWJhbGxvb24tdmlzaWJsZV06YWZ0ZXIge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDApOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG8qPVwiLWxlZnRcIl06aG92ZXI6YmVmb3JlLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvKj1cIi1sZWZ0XCJdW2RhdGEtYmFsbG9vbi12aXNpYmxlXTpiZWZvcmUsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zKj1cIi1yaWdodFwiXTpob3ZlcjpiZWZvcmUsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zKj1cIi1yaWdodFwiXVtkYXRhLWJhbGxvb24tdmlzaWJsZV06YmVmb3JlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAwKTsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvc149XCJ1cFwiXTpiZWZvcmUsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zXj1cInVwXCJdOmFmdGVyIHtcbiAgICBib3R0b206IDEwMCU7XG4gICAgdHJhbnNmb3JtLW9yaWdpbjogdG9wO1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIHZhcigtLWJhbGxvb24tbW92ZSkpOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zXj1cInVwXCJdOmFmdGVyIHtcbiAgICBtYXJnaW4tYm90dG9tOiAxMHB4OyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zPVwidXBcIl06YmVmb3JlLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cInVwXCJdOmFmdGVyIHtcbiAgICBsZWZ0OiA1MCU7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoLTUwJSwgdmFyKC0tYmFsbG9vbi1tb3ZlKSk7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3NePVwiZG93blwiXTpiZWZvcmUsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zXj1cImRvd25cIl06YWZ0ZXIge1xuICAgIHRvcDogMTAwJTtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCBjYWxjKHZhcigtLWJhbGxvb24tbW92ZSkgKiAtMSkpOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zXj1cImRvd25cIl06YWZ0ZXIge1xuICAgIG1hcmdpbi10b3A6IDEwcHg7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3NePVwiZG93blwiXTpiZWZvcmUge1xuICAgIHdpZHRoOiAwO1xuICAgIGhlaWdodDogMDtcbiAgICBib3JkZXI6IDVweCBzb2xpZCB0cmFuc3BhcmVudDtcbiAgICBib3JkZXItYm90dG9tLWNvbG9yOiB2YXIoLS1iYWxsb29uLWNvbG9yKTsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cImRvd25cIl06YWZ0ZXIsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zPVwiZG93blwiXTpiZWZvcmUge1xuICAgIGxlZnQ6IDUwJTtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgtNTAlLCBjYWxjKHZhcigtLWJhbGxvb24tbW92ZSkgKiAtMSkpOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zPVwibGVmdFwiXTpob3ZlcjphZnRlciwgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3M9XCJsZWZ0XCJdW2RhdGEtYmFsbG9vbi12aXNpYmxlXTphZnRlciwgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3M9XCJyaWdodFwiXTpob3ZlcjphZnRlciwgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3M9XCJyaWdodFwiXVtkYXRhLWJhbGxvb24tdmlzaWJsZV06YWZ0ZXIge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC01MCUpOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zPVwibGVmdFwiXTpob3ZlcjpiZWZvcmUsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zPVwibGVmdFwiXVtkYXRhLWJhbGxvb24tdmlzaWJsZV06YmVmb3JlLCBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cInJpZ2h0XCJdOmhvdmVyOmJlZm9yZSwgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3M9XCJyaWdodFwiXVtkYXRhLWJhbGxvb24tdmlzaWJsZV06YmVmb3JlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtNTAlKTsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cImxlZnRcIl06YWZ0ZXIsIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zPVwibGVmdFwiXTpiZWZvcmUge1xuICAgIHJpZ2h0OiAxMDAlO1xuICAgIHRvcDogNTAlO1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKHZhcigtLWJhbGxvb24tbW92ZSksIC01MCUpOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zPVwibGVmdFwiXTphZnRlciB7XG4gICAgbWFyZ2luLXJpZ2h0OiAxMHB4OyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tcG9zPVwibGVmdFwiXTpiZWZvcmUge1xuICAgIHdpZHRoOiAwO1xuICAgIGhlaWdodDogMDtcbiAgICBib3JkZXI6IDVweCBzb2xpZCB0cmFuc3BhcmVudDtcbiAgICBib3JkZXItbGVmdC1jb2xvcjogdmFyKC0tYmFsbG9vbi1jb2xvcik7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3M9XCJyaWdodFwiXTphZnRlciwgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1wb3M9XCJyaWdodFwiXTpiZWZvcmUge1xuICAgIGxlZnQ6IDEwMCU7XG4gICAgdG9wOiA1MCU7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoY2FsYyh2YXIoLS1iYWxsb29uLW1vdmUpICogLTEpLCAtNTAlKTsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cInJpZ2h0XCJdOmFmdGVyIHtcbiAgICBtYXJnaW4tbGVmdDogMTBweDsgfVxuICBbYXJpYS1sYWJlbF1bZGF0YS1iYWxsb29uLXBvc11bZGF0YS1iYWxsb29uLXBvcz1cInJpZ2h0XCJdOmJlZm9yZSB7XG4gICAgd2lkdGg6IDA7XG4gICAgaGVpZ2h0OiAwO1xuICAgIGJvcmRlcjogNXB4IHNvbGlkIHRyYW5zcGFyZW50O1xuICAgIGJvcmRlci1yaWdodC1jb2xvcjogdmFyKC0tYmFsbG9vbi1jb2xvcik7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1sZW5ndGhdOmFmdGVyIHtcbiAgICB3aGl0ZS1zcGFjZTogbm9ybWFsOyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tbGVuZ3RoPVwic21hbGxcIl06YWZ0ZXIge1xuICAgIHdpZHRoOiA4MHB4OyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tbGVuZ3RoPVwibWVkaXVtXCJdOmFmdGVyIHtcbiAgICB3aWR0aDogMTUwcHg7IH1cbiAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1sZW5ndGg9XCJsYXJnZVwiXTphZnRlciB7XG4gICAgd2lkdGg6IDI2MHB4OyB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tbGVuZ3RoPVwieGxhcmdlXCJdOmFmdGVyIHtcbiAgICB3aWR0aDogMzgwcHg7IH1cbiAgICBAbWVkaWEgc2NyZWVuIGFuZCAobWF4LXdpZHRoOiA3NjhweCkge1xuICAgICAgW2FyaWEtbGFiZWxdW2RhdGEtYmFsbG9vbi1wb3NdW2RhdGEtYmFsbG9vbi1sZW5ndGg9XCJ4bGFyZ2VcIl06YWZ0ZXIge1xuICAgICAgICB3aWR0aDogOTB2dzsgfSB9XG4gIFthcmlhLWxhYmVsXVtkYXRhLWJhbGxvb24tcG9zXVtkYXRhLWJhbGxvb24tbGVuZ3RoPVwiZml0XCJdOmFmdGVyIHtcbiAgICB3aWR0aDogMTAwJTsgfVxuIl0sInNvdXJjZVJvb3QiOiIifQ== */
    </style>
    <style>
        @-webkit-keyframes my-face {
            2% {
                transform: translate(0, 1.5px) rotate(1.5deg);
            }

            4% {
                transform: translate(0, -1.5px) rotate(-0.5deg);
            }

            6% {
                transform: translate(0, 1.5px) rotate(-1.5deg);
            }

            8% {
                transform: translate(0, -1.5px) rotate(-1.5deg);
            }

            10% {
                transform: translate(0, 2.5px) rotate(1.5deg);
            }

            12% {
                transform: translate(0, -0.5px) rotate(1.5deg);
            }

            14% {
                transform: translate(0, -1.5px) rotate(1.5deg);
            }

            16% {
                transform: translate(0, -0.5px) rotate(-1.5deg);
            }

            18% {
                transform: translate(0, 0.5px) rotate(-1.5deg);
            }

            20% {
                transform: translate(0, -1.5px) rotate(2.5deg);
            }

            22% {
                transform: translate(0, 0.5px) rotate(-1.5deg);
            }

            24% {
                transform: translate(0, 1.5px) rotate(1.5deg);
            }

            26% {
                transform: translate(0, 0.5px) rotate(0.5deg);
            }

            28% {
                transform: translate(0, 0.5px) rotate(1.5deg);
            }

            30% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            32% {
                transform: translate(0, 1.5px) rotate(-0.5deg);
            }

            34% {
                transform: translate(0, 1.5px) rotate(-0.5deg);
            }

            36% {
                transform: translate(0, -1.5px) rotate(2.5deg);
            }

            38% {
                transform: translate(0, 1.5px) rotate(-1.5deg);
            }

            40% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            42% {
                transform: translate(0, 2.5px) rotate(-1.5deg);
            }

            44% {
                transform: translate(0, 1.5px) rotate(0.5deg);
            }

            46% {
                transform: translate(0, -1.5px) rotate(2.5deg);
            }

            48% {
                transform: translate(0, -0.5px) rotate(0.5deg);
            }

            50% {
                transform: translate(0, 0.5px) rotate(0.5deg);
            }

            52% {
                transform: translate(0, 2.5px) rotate(2.5deg);
            }

            54% {
                transform: translate(0, -1.5px) rotate(1.5deg);
            }

            56% {
                transform: translate(0, 2.5px) rotate(2.5deg);
            }

            58% {
                transform: translate(0, 0.5px) rotate(2.5deg);
            }

            60% {
                transform: translate(0, 2.5px) rotate(2.5deg);
            }

            62% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            64% {
                transform: translate(0, -0.5px) rotate(1.5deg);
            }

            66% {
                transform: translate(0, 1.5px) rotate(-0.5deg);
            }

            68% {
                transform: translate(0, -1.5px) rotate(-0.5deg);
            }

            70% {
                transform: translate(0, 1.5px) rotate(0.5deg);
            }

            72% {
                transform: translate(0, 2.5px) rotate(1.5deg);
            }

            74% {
                transform: translate(0, -0.5px) rotate(0.5deg);
            }

            76% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            78% {
                transform: translate(0, -0.5px) rotate(1.5deg);
            }

            80% {
                transform: translate(0, 1.5px) rotate(1.5deg);
            }

            82% {
                transform: translate(0, -0.5px) rotate(0.5deg);
            }

            84% {
                transform: translate(0, 1.5px) rotate(2.5deg);
            }

            86% {
                transform: translate(0, -1.5px) rotate(-1.5deg);
            }

            88% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            90% {
                transform: translate(0, 2.5px) rotate(-0.5deg);
            }

            92% {
                transform: translate(0, 0.5px) rotate(-0.5deg);
            }

            94% {
                transform: translate(0, 2.5px) rotate(0.5deg);
            }

            96% {
                transform: translate(0, -0.5px) rotate(1.5deg);
            }

            98% {
                transform: translate(0, -1.5px) rotate(-0.5deg);
            }

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }
        }

        @keyframes my-face {
            2% {
                transform: translate(0, 1.5px) rotate(1.5deg);
            }

            4% {
                transform: translate(0, -1.5px) rotate(-0.5deg);
            }

            6% {
                transform: translate(0, 1.5px) rotate(-1.5deg);
            }

            8% {
                transform: translate(0, -1.5px) rotate(-1.5deg);
            }

            10% {
                transform: translate(0, 2.5px) rotate(1.5deg);
            }

            12% {
                transform: translate(0, -0.5px) rotate(1.5deg);
            }

            14% {
                transform: translate(0, -1.5px) rotate(1.5deg);
            }

            16% {
                transform: translate(0, -0.5px) rotate(-1.5deg);
            }

            18% {
                transform: translate(0, 0.5px) rotate(-1.5deg);
            }

            20% {
                transform: translate(0, -1.5px) rotate(2.5deg);
            }

            22% {
                transform: translate(0, 0.5px) rotate(-1.5deg);
            }

            24% {
                transform: translate(0, 1.5px) rotate(1.5deg);
            }

            26% {
                transform: translate(0, 0.5px) rotate(0.5deg);
            }

            28% {
                transform: translate(0, 0.5px) rotate(1.5deg);
            }

            30% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            32% {
                transform: translate(0, 1.5px) rotate(-0.5deg);
            }

            34% {
                transform: translate(0, 1.5px) rotate(-0.5deg);
            }

            36% {
                transform: translate(0, -1.5px) rotate(2.5deg);
            }

            38% {
                transform: translate(0, 1.5px) rotate(-1.5deg);
            }

            40% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            42% {
                transform: translate(0, 2.5px) rotate(-1.5deg);
            }

            44% {
                transform: translate(0, 1.5px) rotate(0.5deg);
            }

            46% {
                transform: translate(0, -1.5px) rotate(2.5deg);
            }

            48% {
                transform: translate(0, -0.5px) rotate(0.5deg);
            }

            50% {
                transform: translate(0, 0.5px) rotate(0.5deg);
            }

            52% {
                transform: translate(0, 2.5px) rotate(2.5deg);
            }

            54% {
                transform: translate(0, -1.5px) rotate(1.5deg);
            }

            56% {
                transform: translate(0, 2.5px) rotate(2.5deg);
            }

            58% {
                transform: translate(0, 0.5px) rotate(2.5deg);
            }

            60% {
                transform: translate(0, 2.5px) rotate(2.5deg);
            }

            62% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            64% {
                transform: translate(0, -0.5px) rotate(1.5deg);
            }

            66% {
                transform: translate(0, 1.5px) rotate(-0.5deg);
            }

            68% {
                transform: translate(0, -1.5px) rotate(-0.5deg);
            }

            70% {
                transform: translate(0, 1.5px) rotate(0.5deg);
            }

            72% {
                transform: translate(0, 2.5px) rotate(1.5deg);
            }

            74% {
                transform: translate(0, -0.5px) rotate(0.5deg);
            }

            76% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            78% {
                transform: translate(0, -0.5px) rotate(1.5deg);
            }

            80% {
                transform: translate(0, 1.5px) rotate(1.5deg);
            }

            82% {
                transform: translate(0, -0.5px) rotate(0.5deg);
            }

            84% {
                transform: translate(0, 1.5px) rotate(2.5deg);
            }

            86% {
                transform: translate(0, -1.5px) rotate(-1.5deg);
            }

            88% {
                transform: translate(0, -0.5px) rotate(2.5deg);
            }

            90% {
                transform: translate(0, 2.5px) rotate(-0.5deg);
            }

            92% {
                transform: translate(0, 0.5px) rotate(-0.5deg);
            }

            94% {
                transform: translate(0, 2.5px) rotate(0.5deg);
            }

            96% {
                transform: translate(0, -0.5px) rotate(1.5deg);
            }

            98% {
                transform: translate(0, -1.5px) rotate(-0.5deg);
            }

            0%,
            100% {
                transform: translate(0, 0) rotate(0deg);
            }
        }

        .dplayer {
            position: relative;
            overflow: hidden;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            line-height: 1;
        }

        .dplayer * {
            box-sizing: content-box;
        }

        .dplayer svg {
            width: 100%;
            height: 100%;
        }

        .dplayer svg path,
        .dplayer svg circle {
            fill: #fff;
        }

        .dplayer:-webkit-full-screen {
            width: 100%;
            height: 100%;
            background: #000;
            position: fixed;
            z-index: 100000;
            left: 0;
            top: 0;
            margin: 0;
            padding: 0;
            transform: translate(0, 0);
        }

        .dplayer.dplayer-no-danmaku .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box .dplayer-setting-showdan,
        .dplayer.dplayer-no-danmaku .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box .dplayer-setting-danmaku,
        .dplayer.dplayer-no-danmaku .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box .dplayer-setting-danunlimit {
            display: none;
        }

        .dplayer.dplayer-no-danmaku .dplayer-controller .dplayer-icons .dplayer-comment {
            display: none;
        }

        .dplayer.dplayer-no-danmaku .dplayer-danmaku {
            display: none;
        }

        .dplayer.dplayer-live .dplayer-time {
            display: none;
        }

        .dplayer.dplayer-live .dplayer-bar-wrap {
            display: none;
        }

        .dplayer.dplayer-live .dplayer-setting-speed {
            display: none;
        }

        .dplayer.dplayer-live .dplayer-setting-loop {
            display: none;
        }

        .dplayer.dplayer-live.dplayer-no-danmaku .dplayer-setting {
            display: none;
        }

        .dplayer.dplayer-arrow .dplayer-danmaku {
            font-size: 18px;
        }

        .dplayer.dplayer-arrow .dplayer-icon {
            margin: 0 -3px;
        }

        .dplayer.dplayer-playing .dplayer-danmaku .dplayer-danmaku-move {
            -webkit-animation-play-state: running;
            animation-play-state: running;
        }

        @media (min-width: 900px) {
            .dplayer.dplayer-playing .dplayer-controller-mask {
                opacity: 0;
            }

            .dplayer.dplayer-playing .dplayer-controller {
                opacity: 0;
            }

            .dplayer.dplayer-playing:hover .dplayer-controller-mask {
                opacity: 1;
            }

            .dplayer.dplayer-playing:hover .dplayer-controller {
                opacity: 1;
            }
        }

        .dplayer.dplayer-loading .dplayer-bezel .diplayer-loading-icon {
            display: block;
        }

        .dplayer.dplayer-loading .dplayer-danmaku,
        .dplayer.dplayer-paused .dplayer-danmaku,
        .dplayer.dplayer-loading .dplayer-danmaku-move,
        .dplayer.dplayer-paused .dplayer-danmaku-move {
            -webkit-animation-play-state: paused;
            animation-play-state: paused;
        }

        .dplayer.dplayer-hide-controller {
            cursor: none;
        }

        .dplayer.dplayer-hide-controller .dplayer-controller-mask {
            opacity: 0;
            transform: translateY(100%);
        }

        .dplayer.dplayer-hide-controller .dplayer-controller {
            opacity: 0;
            transform: translateY(100%);
        }

        .dplayer.dplayer-show-controller .dplayer-controller-mask {
            opacity: 1;
        }

        .dplayer.dplayer-show-controller .dplayer-controller {
            opacity: 1;
        }

        .dplayer.dplayer-fulled {
            width: 100% !important;
            height: 100% !important;
        }

        .dplayer.dplayer-fulled {
            position: fixed;
            z-index: 100000;
            left: 0;
            top: 0;
        }

        .dplayer.dplayer-mobile .dplayer-controller .dplayer-icons .dplayer-volume,
        .dplayer.dplayer-mobile .dplayer-controller .dplayer-icons .dplayer-camera-icon,
        .dplayer.dplayer-mobile .dplayer-controller .dplayer-icons .dplayer-airplay-icon,
        .dplayer.dplayer-mobile .dplayer-controller .dplayer-icons .dplayer-chromecast-icon,
        .dplayer.dplayer-mobile .dplayer-controller .dplayer-icons .dplayer-play-icon {
            display: none;
        }

        .dplayer.dplayer-mobile .dplayer-controller .dplayer-icons .dplayer-full .dplayer-full-in-icon {
            position: static;
            display: inline-block;
        }

        .dplayer.dplayer-mobile .dplayer-bar-time {
            display: none;
        }

        .dplayer.dplayer-mobile.dplayer-hide-controller .dplayer-mobile-play {
            display: none;
        }

        .dplayer.dplayer-mobile .dplayer-mobile-play {
            display: block;
        }

        .dplayer-web-fullscreen-fix {
            position: fixed;
            top: 0;
            left: 0;
            margin: 0;
            padding: 0;
        }

        [data-balloon]:before {
            display: none;
        }

        [data-balloon]:after {
            padding: 0.3em 0.7em;
            background: rgba(17, 17, 17, 0.7);
        }

        [data-balloon][data-balloon-pos="up"]:after {
            margin-bottom: 0;
        }

        .dplayer-bezel {
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            font-size: 22px;
            color: #fff;
            pointer-events: none;
        }

        .dplayer-bezel .dplayer-bezel-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            margin: -26px 0 0 -26px;
            height: 52px;
            width: 52px;
            padding: 12px;
            box-sizing: border-box;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            opacity: 0;
            pointer-events: none;
        }

        .dplayer-bezel .dplayer-bezel-icon.dplayer-bezel-transition {
            -webkit-animation: bezel-hide 0.5s linear;
            animation: bezel-hide 0.5s linear;
        }

        @-webkit-keyframes bezel-hide {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(2);
            }
        }

        @keyframes bezel-hide {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(2);
            }
        }

        .dplayer-bezel .dplayer-danloading {
            position: absolute;
            top: 50%;
            margin-top: -7px;
            width: 100%;
            text-align: center;
            font-size: 14px;
            line-height: 14px;
            -webkit-animation: my-face 5s infinite ease-in-out;
            animation: my-face 5s infinite ease-in-out;
        }

        .dplayer-bezel .diplayer-loading-icon {
            display: none;
            position: absolute;
            top: 50%;
            left: 50%;
            margin: -18px 0 0 -18px;
            height: 36px;
            width: 36px;
            pointer-events: none;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-hide {
            display: none;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-dot {
            -webkit-animation: diplayer-loading-dot-fade 0.8s ease infinite;
            animation: diplayer-loading-dot-fade 0.8s ease infinite;
            opacity: 0;
            transform-origin: 4px 4px;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-dot.diplayer-loading-dot-1 {
            -webkit-animation-delay: 0.1s;
            animation-delay: 0.1s;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-dot.diplayer-loading-dot-2 {
            -webkit-animation-delay: 0.2s;
            animation-delay: 0.2s;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-dot.diplayer-loading-dot-3 {
            -webkit-animation-delay: 0.3s;
            animation-delay: 0.3s;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-dot.diplayer-loading-dot-4 {
            -webkit-animation-delay: 0.4s;
            animation-delay: 0.4s;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-dot.diplayer-loading-dot-5 {
            -webkit-animation-delay: 0.5s;
            animation-delay: 0.5s;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-dot.diplayer-loading-dot-6 {
            -webkit-animation-delay: 0.6s;
            animation-delay: 0.6s;
        }

        .dplayer-bezel .diplayer-loading-icon .diplayer-loading-dot.diplayer-loading-dot-7 {
            -webkit-animation-delay: 0.7s;
            animation-delay: 0.7s;
        }

        @-webkit-keyframes diplayer-loading-dot-fade {
            0% {
                opacity: 0.7;
                transform: scale(1.2, 1.2);
            }

            50% {
                opacity: 0.25;
                transform: scale(0.9, 0.9);
            }

            to {
                opacity: 0.25;
                transform: scale(0.85, 0.85);
            }
        }

        @keyframes diplayer-loading-dot-fade {
            0% {
                opacity: 0.7;
                transform: scale(1.2, 1.2);
            }

            50% {
                opacity: 0.25;
                transform: scale(0.9, 0.9);
            }

            to {
                opacity: 0.25;
                transform: scale(0.85, 0.85);
            }
        }

        .dplayer-controller-mask {
            background: url(data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAADGCAYAAAAT+OqFAAAAdklEQVQoz42QQQ7AIAgEF/T/D+kbq/RWAlnQyyazA4aoAB4FsBSA/bFjuF1EOL7VbrIrBuusmrt4ZZORfb6ehbWdnRHEIiITaEUKa5EJqUakRSaEYBJSCY2dEstQY7AuxahwXFrvZmWl2rh4JZ07z9dLtesfNj5q0FU3A5ObbwAAAABJRU5ErkJggg==) repeat-x bottom;
            height: 98px;
            width: 100%;
            position: absolute;
            bottom: 0;
            transition: all 0.3s ease;
        }

        .dplayer-controller {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 41px;
            padding: 0 20px;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            transition: all 0.3s ease;
        }

        .dplayer-controller.dplayer-controller-comment .dplayer-icons {
            display: none;
        }

        .dplayer-controller.dplayer-controller-comment .dplayer-icons.dplayer-comment-box {
            display: block;
        }

        .dplayer-controller .dplayer-bar-wrap {
            padding: 5px 0;
            cursor: pointer;
            position: absolute;
            bottom: 33px;
            width: calc(100% - 40px);
            height: 3px;
        }

        .dplayer-controller .dplayer-bar-wrap:hover .dplayer-bar .dplayer-played .dplayer-thumb {
            transform: scale(1);
        }

        .dplayer-controller .dplayer-bar-wrap:hover .dplayer-highlight {
            display: block;
            width: 8px;
            transform: translateX(-4px);
            top: 4px;
            height: 40%;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-highlight {
            z-index: 12;
            position: absolute;
            top: 5px;
            width: 6px;
            height: 20%;
            border-radius: 6px;
            background-color: #fff;
            text-align: center;
            transform: translateX(-3px);
            transition: all 0.2s ease-in-out;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-highlight:hover .dplayer-highlight-text {
            display: block;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-highlight:hover~.dplayer-bar-preview {
            opacity: 0;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-highlight:hover~.dplayer-bar-time {
            opacity: 0;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-highlight .dplayer-highlight-text {
            display: none;
            position: absolute;
            left: 50%;
            top: -24px;
            padding: 5px 8px;
            background-color: rgba(0, 0, 0, 0.62);
            color: #fff;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            transform: translateX(-50%);
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-bar-preview {
            position: absolute;
            background: #fff;
            pointer-events: none;
            display: none;
            background-size: 16000px 100%;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-bar-preview-canvas {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 1;
            pointer-events: none;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-bar-time {
            position: absolute;
            left: 0px;
            top: -20px;
            border-radius: 4px;
            padding: 5px 7px;
            background-color: rgba(0, 0, 0, 0.62);
            color: #fff;
            font-size: 12px;
            text-align: center;
            opacity: 1;
            transition: opacity 0.1s ease-in-out;
            word-wrap: normal;
            word-break: normal;
            z-index: 2;
            pointer-events: none;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-bar-time.hidden {
            opacity: 0;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-bar {
            position: relative;
            height: 3px;
            width: 100%;
            background: rgba(255, 255, 255, 0.2);
            cursor: pointer;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-bar .dplayer-loaded {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.4);
            height: 3px;
            transition: all 0.5s ease;
            will-change: width;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-bar .dplayer-played {
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            height: 3px;
            will-change: width;
        }

        .dplayer-controller .dplayer-bar-wrap .dplayer-bar .dplayer-played .dplayer-thumb {
            position: absolute;
            top: 0;
            right: 5px;
            margin-top: -4px;
            margin-right: -10px;
            height: 11px;
            width: 11px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            transform: scale(0);
        }

        .dplayer-controller .dplayer-icons {
            height: 38px;
            position: absolute;
            bottom: 0;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box {
            display: none;
            position: absolute;
            transition: all 0.3s ease-in-out;
            z-index: 2;
            height: 38px;
            bottom: 0;
            left: 20px;
            right: 20px;
            color: #fff;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-icon {
            padding: 7px;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-icon {
            position: absolute;
            left: 0;
            top: 0;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-send-icon {
            position: absolute;
            right: 0;
            top: 0;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box {
            position: absolute;
            background: rgba(28, 28, 28, 0.9);
            bottom: 41px;
            left: 0;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
            border-radius: 4px;
            padding: 10px 10px 16px;
            font-size: 14px;
            width: 204px;
            transition: all 0.3s ease-in-out;
            transform: scale(0);
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box.dplayer-comment-setting-open {
            transform: scale(1);
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box input[type=radio] {
            display: none;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box label {
            cursor: pointer;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-title {
            font-size: 13px;
            color: #fff;
            line-height: 30px;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-type {
            font-size: 0;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-type .dplayer-comment-setting-title {
            margin-bottom: 6px;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-type label:nth-child(2) span {
            border-radius: 4px 0 0 4px;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-type label:nth-child(4) span {
            border-radius: 0 4px 4px 0;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-type span {
            width: 33%;
            padding: 4px 6px;
            line-height: 16px;
            display: inline-block;
            font-size: 12px;
            color: #fff;
            border: 1px solid #fff;
            margin-right: -1px;
            box-sizing: border-box;
            text-align: center;
            cursor: pointer;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-type input:checked+span {
            background: #E4E4E6;
            color: #1c1c1c;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-color {
            font-size: 0;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-color label {
            font-size: 0;
            padding: 6px;
            display: inline-block;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-color span {
            width: 22px;
            height: 22px;
            display: inline-block;
            border-radius: 50%;
            box-sizing: border-box;
            cursor: pointer;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-setting-box .dplayer-comment-setting-color span:hover {
            -webkit-animation: my-face 5s infinite ease-in-out;
            animation: my-face 5s infinite ease-in-out;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-input {
            outline: none;
            border: none;
            padding: 8px 31px;
            font-size: 14px;
            line-height: 18px;
            text-align: center;
            border-radius: 4px;
            background: none;
            margin: 0;
            height: 100%;
            box-sizing: border-box;
            width: 100%;
            color: #fff;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-input::-moz-placeholder {
            color: #fff;
            opacity: 0.8;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-input::placeholder {
            color: #fff;
            opacity: 0.8;
        }

        .dplayer-controller .dplayer-icons.dplayer-comment-box .dplayer-comment-input::-ms-clear {
            display: none;
        }

        .dplayer-controller .dplayer-icons.dplayer-icons-left .dplayer-icon {
            padding: 7px;
        }

        .dplayer-controller .dplayer-icons.dplayer-icons-right {
            right: 20px;
        }

        .dplayer-controller .dplayer-icons.dplayer-icons-right .dplayer-icon {
            padding: 8px;
        }

        .dplayer-controller .dplayer-icons .dplayer-time,
        .dplayer-controller .dplayer-icons .dplayer-live-badge {
            line-height: 38px;
            color: #eee;
            text-shadow: 0 0 2px rgba(0, 0, 0, 0.5);
            vertical-align: middle;
            font-size: 13px;
            cursor: default;
        }

        .dplayer-controller .dplayer-icons .dplayer-live-dot {
            display: inline-block;
            width: 6px;
            height: 6px;
            vertical-align: 4%;
            margin-right: 5px;
            content: '';
            border-radius: 6px;
        }

        .dplayer-controller .dplayer-icons .dplayer-icon {
            width: 40px;
            height: 100%;
            border: none;
            background-color: transparent;
            outline: none;
            cursor: pointer;
            vertical-align: middle;
            box-sizing: border-box;
            display: inline-block;
        }

        .dplayer-controller .dplayer-icons .dplayer-icon .dplayer-icon-content {
            transition: all 0.2s ease-in-out;
            opacity: 0.8;
        }

        .dplayer-controller .dplayer-icons .dplayer-icon:hover .dplayer-icon-content {
            opacity: 1;
        }

        .dplayer-controller .dplayer-icons .dplayer-icon.dplayer-quality-icon {
            color: #fff;
            width: auto;
            line-height: 22px;
            font-size: 14px;
        }

        .dplayer-controller .dplayer-icons .dplayer-icon.dplayer-comment-icon {
            padding: 10px 9px 9px;
        }

        .dplayer-controller .dplayer-icons .dplayer-icon.dplayer-setting-icon {
            padding-top: 8.5px;
        }

        .dplayer-controller .dplayer-icons .dplayer-icon.dplayer-volume-icon {
            width: 43px;
        }

        .dplayer-controller .dplayer-icons .dplayer-volume {
            position: relative;
            display: inline-block;
            cursor: pointer;
            height: 100%;
        }

        .dplayer-controller .dplayer-icons .dplayer-volume:hover .dplayer-volume-bar-wrap .dplayer-volume-bar {
            width: 45px;
        }

        .dplayer-controller .dplayer-icons .dplayer-volume:hover .dplayer-volume-bar-wrap .dplayer-volume-bar .dplayer-volume-bar-inner .dplayer-thumb {
            transform: scale(1);
        }

        .dplayer-controller .dplayer-icons .dplayer-volume.dplayer-volume-active .dplayer-volume-bar-wrap .dplayer-volume-bar {
            width: 45px;
        }

        .dplayer-controller .dplayer-icons .dplayer-volume.dplayer-volume-active .dplayer-volume-bar-wrap .dplayer-volume-bar .dplayer-volume-bar-inner .dplayer-thumb {
            transform: scale(1);
        }

        .dplayer-controller .dplayer-icons .dplayer-volume .dplayer-volume-bar-wrap {
            display: inline-block;
            margin: 0 10px 0 -5px;
            vertical-align: middle;
            height: 100%;
        }

        .dplayer-controller .dplayer-icons .dplayer-volume .dplayer-volume-bar-wrap .dplayer-volume-bar {
            position: relative;
            top: 17px;
            width: 0;
            height: 3px;
            background: #aaa;
            transition: all 0.3s ease-in-out;
        }

        .dplayer-controller .dplayer-icons .dplayer-volume .dplayer-volume-bar-wrap .dplayer-volume-bar .dplayer-volume-bar-inner {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 100%;
            transition: all 0.1s ease;
            will-change: width;
        }

        .dplayer-controller .dplayer-icons .dplayer-volume .dplayer-volume-bar-wrap .dplayer-volume-bar .dplayer-volume-bar-inner .dplayer-thumb {
            position: absolute;
            top: 0;
            right: 5px;
            margin-top: -4px;
            margin-right: -10px;
            height: 11px;
            width: 11px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            transform: scale(0);
        }

        .dplayer-controller .dplayer-icons .dplayer-subtitle-btn {
            display: inline-block;
            height: 100%;
        }

        .dplayer-controller .dplayer-icons .dplayer-subtitles {
            display: inline-block;
            height: 100%;
        }

        .dplayer-controller .dplayer-icons .dplayer-subtitles .dplayer-subtitles-box {
            position: absolute;
            right: 0;
            bottom: 50px;
            transform: scale(0);
            width: -webkit-fit-content;
            width: -moz-fit-content;
            width: fit-content;
            max-width: 240px;
            min-width: 120px;
            border-radius: 2px;
            background: rgba(28, 28, 28, 0.9);
            padding: 7px 0;
            transition: all 0.3s ease-in-out;
            overflow: auto;
            z-index: 2;
        }

        .dplayer-controller .dplayer-icons .dplayer-subtitles .dplayer-subtitles-box.dplayer-subtitles-panel {
            display: block;
        }

        .dplayer-controller .dplayer-icons .dplayer-subtitles .dplayer-subtitles-box.dplayer-subtitles-box-open {
            transform: scale(1);
        }

        .dplayer-controller .dplayer-icons .dplayer-subtitles .dplayer-subtitles-item {
            height: 30px;
            padding: 5px 10px;
            box-sizing: border-box;
            cursor: pointer;
            position: relative;
        }

        .dplayer-controller .dplayer-icons .dplayer-subtitles .dplayer-subtitles-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .dplayer-controller .dplayer-icons .dplayer-setting {
            display: inline-block;
            height: 100%;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box {
            position: absolute;
            right: 0;
            bottom: 50px;
            transform: scale(0);
            width: 150px;
            border-radius: 2px;
            background: rgba(28, 28, 28, 0.9);
            padding: 7px 0;
            transition: all 0.3s ease-in-out;
            overflow: hidden;
            z-index: 2;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box>div {
            display: none;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box>div.dplayer-setting-origin-panel {
            display: block;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box.dplayer-setting-box-open {
            transform: scale(1);
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box.dplayer-setting-box-narrow {
            width: 70px;
            text-align: center;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box.dplayer-setting-box-speed .dplayer-setting-origin-panel {
            display: none;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-box.dplayer-setting-box-speed .dplayer-setting-speed-panel {
            display: block;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-item,
        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-speed-item {
            height: 30px;
            padding: 5px 10px;
            box-sizing: border-box;
            cursor: pointer;
            position: relative;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-item:hover,
        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-speed-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku {
            padding: 5px 0;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku .dplayer-label {
            padding: 0 10px;
            display: inline;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku:hover .dplayer-label {
            display: none;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku:hover .dplayer-danmaku-bar-wrap {
            display: inline-block;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku.dplayer-setting-danmaku-active .dplayer-label {
            display: none;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku.dplayer-setting-danmaku-active .dplayer-danmaku-bar-wrap {
            display: inline-block;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku .dplayer-danmaku-bar-wrap {
            padding: 0 10px;
            box-sizing: border-box;
            display: none;
            vertical-align: middle;
            height: 100%;
            width: 100%;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku .dplayer-danmaku-bar-wrap .dplayer-danmaku-bar {
            position: relative;
            top: 8.5px;
            width: 100%;
            height: 3px;
            background: #fff;
            transition: all 0.3s ease-in-out;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku .dplayer-danmaku-bar-wrap .dplayer-danmaku-bar .dplayer-danmaku-bar-inner {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 100%;
            transition: all 0.1s ease;
            background: #aaa;
            will-change: width;
        }

        .dplayer-controller .dplayer-icons .dplayer-setting .dplayer-setting-danmaku .dplayer-danmaku-bar-wrap .dplayer-danmaku-bar .dplayer-danmaku-bar-inner .dplayer-thumb {
            position: absolute;
            top: 0;
            right: 5px;
            margin-top: -4px;
            margin-right: -10px;
            height: 11px;
            width: 11px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            background: #aaa;
        }

        .dplayer-controller .dplayer-icons .dplayer-full {
            display: inline-block;
            height: 100%;
            position: relative;
        }

        .dplayer-controller .dplayer-icons .dplayer-full:hover .dplayer-full-in-icon {
            display: block;
        }

        .dplayer-controller .dplayer-icons .dplayer-full .dplayer-full-in-icon {
            position: absolute;
            top: -30px;
            z-index: 1;
            display: none;
        }

        .dplayer-controller .dplayer-icons .dplayer-quality {
            position: relative;
            display: inline-block;
            height: 100%;
            z-index: 2;
        }

        .dplayer-controller .dplayer-icons .dplayer-quality:hover .dplayer-quality-list {
            display: block;
        }

        .dplayer-controller .dplayer-icons .dplayer-quality:hover .dplayer-quality-mask {
            display: block;
        }

        .dplayer-controller .dplayer-icons .dplayer-quality .dplayer-quality-mask {
            display: none;
            position: absolute;
            bottom: 38px;
            left: -18px;
            width: 80px;
            padding-bottom: 12px;
        }

        .dplayer-controller .dplayer-icons .dplayer-quality .dplayer-quality-list {
            display: none;
            font-size: 12px;
            width: 80px;
            border-radius: 2px;
            background: rgba(28, 28, 28, 0.9);
            padding: 5px 0;
            transition: all 0.3s ease-in-out;
            overflow: hidden;
            color: #fff;
            text-align: center;
        }

        .dplayer-controller .dplayer-icons .dplayer-quality .dplayer-quality-item {
            height: 25px;
            box-sizing: border-box;
            cursor: pointer;
            line-height: 25px;
        }

        .dplayer-controller .dplayer-icons .dplayer-quality .dplayer-quality-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .dplayer-controller .dplayer-icons .dplayer-comment {
            display: inline-block;
            height: 100%;
        }

        .dplayer-controller .dplayer-icons .dplayer-label {
            color: #eee;
            font-size: 13px;
            display: inline-block;
            vertical-align: middle;
            white-space: nowrap;
        }

        .dplayer-controller .dplayer-icons .dplayer-toggle {
            width: 32px;
            height: 20px;
            text-align: center;
            font-size: 0;
            vertical-align: middle;
            position: absolute;
            top: 5px;
            right: 10px;
        }

        .dplayer-controller .dplayer-icons .dplayer-toggle input {
            max-height: 0;
            max-width: 0;
            display: none;
        }

        .dplayer-controller .dplayer-icons .dplayer-toggle input+label {
            display: inline-block;
            position: relative;
            box-shadow: #dfdfdf 0 0 0 0 inset;
            border: 1px solid #dfdfdf;
            height: 20px;
            width: 32px;
            border-radius: 10px;
            box-sizing: border-box;
            cursor: pointer;
            transition: 0.2s ease-in-out;
        }

        .dplayer-controller .dplayer-icons .dplayer-toggle input+label:before {
            content: "";
            position: absolute;
            display: block;
            height: 18px;
            width: 18px;
            top: 0;
            left: 0;
            border-radius: 15px;
            transition: 0.2s ease-in-out;
        }

        .dplayer-controller .dplayer-icons .dplayer-toggle input+label:after {
            content: "";
            position: absolute;
            display: block;
            left: 0;
            top: 0;
            border-radius: 15px;
            background: #fff;
            transition: 0.2s ease-in-out;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
            height: 18px;
            width: 18px;
        }

        .dplayer-controller .dplayer-icons .dplayer-toggle input:checked+label {
            border-color: rgba(255, 255, 255, 0.5);
        }

        .dplayer-controller .dplayer-icons .dplayer-toggle input:checked+label:before {
            width: 30px;
            background: rgba(255, 255, 255, 0.5);
        }

        .dplayer-controller .dplayer-icons .dplayer-toggle input:checked+label:after {
            left: 12px;
        }

        .dplayer-mobile-play {
            display: none;
            width: 50px;
            height: 50px;
            border: none;
            background-color: transparent;
            outline: none;
            cursor: pointer;
            box-sizing: border-box;
            bottom: 0;
            opacity: 0.8;
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
        }

        .dplayer-danmaku {
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            bottom: 0;
            font-size: 22px;
            color: #fff;
        }

        .dplayer-danmaku .dplayer-danmaku-item {
            display: inline-block;
            pointer-events: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            user-select: none;
            cursor: default;
            white-space: nowrap;
            text-shadow: 0.5px 0.5px 0.5px rgba(0, 0, 0, 0.5);
        }

        .dplayer-danmaku .dplayer-danmaku-item--demo {
            position: absolute;
            visibility: hidden;
        }

        .dplayer-danmaku .dplayer-danmaku-right {
            position: absolute;
            right: 0;
            transform: translateX(100%);
        }

        .dplayer-danmaku .dplayer-danmaku-right.dplayer-danmaku-move {
            will-change: transform;
            -webkit-animation-name: 'danmaku';
            animation-name: 'danmaku';
            -webkit-animation-timing-function: linear;
            animation-timing-function: linear;
            -webkit-animation-play-state: paused;
            animation-play-state: paused;
        }

        @-webkit-keyframes danmaku {
            from {
                transform: translateX(100%);
            }
        }

        @keyframes danmaku {
            from {
                transform: translateX(100%);
            }
        }

        .dplayer-danmaku .dplayer-danmaku-top,
        .dplayer-danmaku .dplayer-danmaku-bottom {
            position: absolute;
            width: 100%;
            text-align: center;
            visibility: hidden;
        }

        .dplayer-danmaku .dplayer-danmaku-top.dplayer-danmaku-move,
        .dplayer-danmaku .dplayer-danmaku-bottom.dplayer-danmaku-move {
            will-change: visibility;
            -webkit-animation-name: 'danmaku-center';
            animation-name: 'danmaku-center';
            -webkit-animation-timing-function: linear;
            animation-timing-function: linear;
            -webkit-animation-play-state: paused;
            animation-play-state: paused;
        }

        @-webkit-keyframes danmaku-center {
            from {
                visibility: visible;
            }

            to {
                visibility: visible;
            }
        }

        @keyframes danmaku-center {
            from {
                visibility: visible;
            }

            to {
                visibility: visible;
            }
        }

        .dplayer-logo {
            pointer-events: none;
            position: absolute;
            left: 20px;
            top: 20px;
            max-width: 50px;
            max-height: 50px;
        }

        .dplayer-logo img {
            max-width: 100%;
            max-height: 100%;
            background: none;
        }

        .dplayer-menu {
            position: absolute;
            width: 170px;
            border-radius: 2px;
            background: rgba(28, 28, 28, 0.85);
            padding: 5px 0;
            overflow: hidden;
            z-index: 3;
            display: none;
        }

        .dplayer-menu.dplayer-menu-show {
            display: block;
        }

        .dplayer-menu .dplayer-menu-item {
            height: 30px;
            box-sizing: border-box;
            cursor: pointer;
        }

        .dplayer-menu .dplayer-menu-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .dplayer-menu .dplayer-menu-item a {
            padding: 0 10px;
            line-height: 30px;
            color: #eee;
            font-size: 13px;
            display: inline-block;
            vertical-align: middle;
            width: 100%;
            box-sizing: border-box;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .dplayer-menu .dplayer-menu-item a:hover {
            text-decoration: none;
        }

        .dplayer-notice-list {
            position: absolute;
            bottom: 60px;
            left: 20px;
        }

        .dplayer-notice-list .dplayer-notice {
            border-radius: 2px;
            background: rgba(28, 28, 28, 0.9);
            transition: all 0.3s ease-in-out;
            overflow: hidden;
            color: #fff;
            display: table;
            pointer-events: none;
            -webkit-animation: showNotice 0.3s ease 1 forwards;
            animation: showNotice 0.3s ease 1 forwards;
        }

        .dplayer-notice-list .remove-notice {
            -webkit-animation: removeNotice 0.3s ease 1 forwards;
            animation: removeNotice 0.3s ease 1 forwards;
        }

        @-webkit-keyframes showNotice {
            from {
                padding: 0;
                font-size: 0;
                margin-top: 0;
            }

            to {
                padding: 7px 20px;
                font-size: 14px;
                margin-top: 5px;
            }
        }

        @keyframes showNotice {
            from {
                padding: 0;
                font-size: 0;
                margin-top: 0;
            }

            to {
                padding: 7px 20px;
                font-size: 14px;
                margin-top: 5px;
            }
        }

        @-webkit-keyframes removeNotice {
            0% {
                padding: 7px 20px;
                font-size: 14px;
                margin-top: 5px;
            }

            20% {
                font-size: 12px;
            }

            21% {
                font-size: 0;
                padding: 7px 10px;
            }

            100% {
                padding: 0;
                margin-top: 0;
                font-size: 0;
            }
        }

        @keyframes removeNotice {
            0% {
                padding: 7px 20px;
                font-size: 14px;
                margin-top: 5px;
            }

            20% {
                font-size: 12px;
            }

            21% {
                font-size: 0;
                padding: 7px 10px;
            }

            100% {
                padding: 0;
                margin-top: 0;
                font-size: 0;
            }
        }

        .dplayer-subtitle {
            position: absolute;
            bottom: 40px;
            width: 90%;
            left: 5%;
            text-align: center;
            color: #fff;
            text-shadow: 0.5px 0.5px 0.5px rgba(0, 0, 0, 0.5);
            font-size: 20px;
        }

        .dplayer-subtitle.dplayer-subtitle-hide {
            display: none;
        }

        .dplayer-mask {
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1;
            display: none;
        }

        .dplayer-mask.dplayer-mask-show {
            display: block;
        }

        .dplayer-video-wrap {
            position: relative;
            background: #000;
            font-size: 0;
            width: 100%;
            height: 100%;
        }

        .dplayer-video-wrap .dplayer-video {
            width: 100%;
            height: 100%;
            display: none;
        }

        .dplayer-video-wrap .dplayer-video-current {
            display: block;
        }

        .dplayer-video-wrap .dplayer-video-prepare {
            display: none;
        }

        .dplayer-info-panel {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 400px;
            background: rgba(28, 28, 28, 0.8);
            padding: 10px;
            color: #fff;
            font-size: 12px;
            border-radius: 2px;
        }

        .dplayer-info-panel-hide {
            display: none;
        }

        .dplayer-info-panel .dplayer-info-panel-close {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 10px;
        }

        .dplayer-info-panel .dplayer-info-panel-item>span {
            display: inline-block;
            vertical-align: middle;
            line-height: 15px;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .dplayer-info-panel .dplayer-info-panel-item-title {
            width: 100px;
            text-align: right;
            margin-right: 10px;
        }

        .dplayer-info-panel .dplayer-info-panel-item-data {
            width: 260px;
        }

        /*# sourceMappingURL=data:application/json;base64,eyJ2ZXJzaW9uIjozLCJzb3VyY2VzIjpbIndlYnBhY2s6Ly8uL3NyYy9jc3MvZ2xvYmFsLmxlc3MiLCJ3ZWJwYWNrOi8vLi9zcmMvY3NzL2luZGV4Lmxlc3MiLCJ3ZWJwYWNrOi8vLi9zcmMvY3NzL3BsYXllci5sZXNzIiwid2VicGFjazovLy4vc3JjL2Nzcy9iYWxsb29uLmxlc3MiLCJ3ZWJwYWNrOi8vLi9zcmMvY3NzL2JlemVsLmxlc3MiLCJ3ZWJwYWNrOi8vLi9zcmMvY3NzL3ZpZGVvLmxlc3MiLCJ3ZWJwYWNrOi8vLi9zcmMvY3NzL2NvbnRyb2xsZXIubGVzcyIsIndlYnBhY2s6Ly8uL3NyYy9jc3MvZGFubWFrdS5sZXNzIiwid2VicGFjazovLy4vc3JjL2Nzcy9sb2dvLmxlc3MiLCJ3ZWJwYWNrOi8vLi9zcmMvY3NzL21lbnUubGVzcyIsIndlYnBhY2s6Ly8uL3NyYy9jc3Mvbm90aWNlLmxlc3MiLCJ3ZWJwYWNrOi8vLi9zcmMvY3NzL3N1YnRpdGxlLmxlc3MiLCJ3ZWJwYWNrOi8vLi9zcmMvY3NzL2luZm8tcGFuZWwubGVzcyJdLCJuYW1lcyI6W10sIm1hcHBpbmdzIjoiQUFBQTtFQUNJO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFOztJQUVJLHVDQUFBO0VDRU47QUFDRjtBRHpKQTtFQUNJO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksNkNBQUE7RUNFTjtFREFFO0lBQ0ksOENBQUE7RUNFTjtFREFFO0lBQ0ksK0NBQUE7RUNFTjtFREFFOztJQUVJLHVDQUFBO0VDRU47QUFDRjtBQ3pKQTtFQUNJLGtCQUFBO0VBQ0EsZ0JBQUE7RUFDQSx5QkFBQTtLQUFBLHNCQUFBO1VBQUEsaUJBQUE7RUFDQSxjQUFBO0FEMkpKO0FDL0pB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WUFBQTtFQUNBLFdBQUE7RUFDQSxZQUFBO0FKZ3VDSjtBSXJ1Q0E7RUFPUSxXQUFBO0VBQ0EsWUFBQTtFQUNBLGFBQUE7QUppdUNSO0FJMXVDQTtFQVlRLGNBQUE7QUppdUNSO0FJN3VDQTtFQWVRLGFBQUE7QUppdUNSO0FXN3ZDQTtFQUNJLGtCQUFBO0VBQ0EsU0FBQTtFQUNBLFVBQUE7RUFDQSxZQUFBO0VBQ0EsaUNBQUE7RUFDQSxhQUFBO0VBQ0EsV0FBQTtFQUNBLGVBQUE7RUFDQSxrQkFBQTtBWCt2Q0o7QVc3dkNJO0VBQ0ksYUFBQTtBWCt2Q1I7QVczd0NBO0VBZ0JRLGVBQUE7RUFDQSxrQkFBQTtFQUNBLFdBQUE7RUFDQSxTQUFBO0FYOHZDUjtBVzF2Q1E7RUFDSSxxQkFBQTtFQUNBLHNCQUFBO0VBQ0EsaUJBQUE7RUFDQSxtQkFBQTtFQUNBLHVCQUFBO0VBQ0EsZ0JBQUE7QVg0dkNaO0FXenhDQTtFQWtDUSxZQUFBO0VBQ0EsaUJBQUE7RUFDQSxrQkFBQTtBWDB2Q1I7QVc5eENBO0VBd0NRLFlBQUE7QVh5dkNSIiwic291cmNlc0NvbnRlbnQiOlsiQGtleWZyYW1lcyBteS1mYWNlIHtcbiAgICAyJSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDEuNXB4KSByb3RhdGUoMS41ZGVnKTtcbiAgICB9XG4gICAgNCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgtMC41ZGVnKTtcbiAgICB9XG4gICAgNiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICAgIH1cbiAgICA4JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0xLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICAgIH1cbiAgICAxMCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAyLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gICAgfVxuICAgIDEyJSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gICAgfVxuICAgIDE0JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0xLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gICAgfVxuICAgIDE2JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICAgIH1cbiAgICAxOCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAwLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICAgIH1cbiAgICAyMCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICAgIH1cbiAgICAyMiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAwLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICAgIH1cbiAgICAyNCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gICAgfVxuICAgIDI2JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDAuNXB4KSByb3RhdGUoMC41ZGVnKTtcbiAgICB9XG4gICAgMjglIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMC41cHgpIHJvdGF0ZSgxLjVkZWcpO1xuICAgIH1cbiAgICAzMCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICAgIH1cbiAgICAzMiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKC0wLjVkZWcpO1xuICAgIH1cbiAgICAzNCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKC0wLjVkZWcpO1xuICAgIH1cbiAgICAzNiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICAgIH1cbiAgICAzOCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICAgIH1cbiAgICA0MCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICAgIH1cbiAgICA0MiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAyLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICAgIH1cbiAgICA0NCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKDAuNWRlZyk7XG4gICAgfVxuICAgIDQ2JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0xLjVweCkgcm90YXRlKDIuNWRlZyk7XG4gICAgfVxuICAgIDQ4JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDAuNWRlZyk7XG4gICAgfVxuICAgIDUwJSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDAuNXB4KSByb3RhdGUoMC41ZGVnKTtcbiAgICB9XG4gICAgNTIlIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMi41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICAgIH1cbiAgICA1NCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgxLjVkZWcpO1xuICAgIH1cbiAgICA1NiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAyLjVweCkgcm90YXRlKDIuNWRlZyk7XG4gICAgfVxuICAgIDU4JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDAuNXB4KSByb3RhdGUoMi41ZGVnKTtcbiAgICB9XG4gICAgNjAlIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMi41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICAgIH1cbiAgICA2MiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICAgIH1cbiAgICA2NCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgxLjVkZWcpO1xuICAgIH1cbiAgICA2NiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKC0wLjVkZWcpO1xuICAgIH1cbiAgICA2OCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgtMC41ZGVnKTtcbiAgICB9XG4gICAgNzAlIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMS41cHgpIHJvdGF0ZSgwLjVkZWcpO1xuICAgIH1cbiAgICA3MiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAyLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gICAgfVxuICAgIDc0JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDAuNWRlZyk7XG4gICAgfVxuICAgIDc2JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDIuNWRlZyk7XG4gICAgfVxuICAgIDc4JSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gICAgfVxuICAgIDgwJSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDEuNXB4KSByb3RhdGUoMS41ZGVnKTtcbiAgICB9XG4gICAgODIlIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTAuNXB4KSByb3RhdGUoMC41ZGVnKTtcbiAgICB9XG4gICAgODQlIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMS41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICAgIH1cbiAgICA4NiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgtMS41ZGVnKTtcbiAgICB9XG4gICAgODglIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTAuNXB4KSByb3RhdGUoMi41ZGVnKTtcbiAgICB9XG4gICAgOTAlIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMi41cHgpIHJvdGF0ZSgtMC41ZGVnKTtcbiAgICB9XG4gICAgOTIlIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMC41cHgpIHJvdGF0ZSgtMC41ZGVnKTtcbiAgICB9XG4gICAgOTQlIHtcbiAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMi41cHgpIHJvdGF0ZSgwLjVkZWcpO1xuICAgIH1cbiAgICA5NiUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgxLjVkZWcpO1xuICAgIH1cbiAgICA5OCUge1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgtMC41ZGVnKTtcbiAgICB9XG4gICAgMCUsXG4gICAgMTAwJSB7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDApIHJvdGF0ZSgwZGVnKTtcbiAgICB9XG59IiwiQGltcG9ydCAnLi4vLi4vbm9kZV9tb2R1bGVzL2JhbGxvb24tY3NzL2JhbGxvb24uY3NzJztcbkBrZXlmcmFtZXMgbXktZmFjZSB7XG4gIDIlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gIH1cbiAgNCUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0xLjVweCkgcm90YXRlKC0wLjVkZWcpO1xuICB9XG4gIDYlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICB9XG4gIDglIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgtMS41ZGVnKTtcbiAgfVxuICAxMCUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDIuNXB4KSByb3RhdGUoMS41ZGVnKTtcbiAgfVxuICAxMiUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gIH1cbiAgMTQlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgxLjVkZWcpO1xuICB9XG4gIDE2JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTAuNXB4KSByb3RhdGUoLTEuNWRlZyk7XG4gIH1cbiAgMTglIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAwLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICB9XG4gIDIwJSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTEuNXB4KSByb3RhdGUoMi41ZGVnKTtcbiAgfVxuICAyMiUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDAuNXB4KSByb3RhdGUoLTEuNWRlZyk7XG4gIH1cbiAgMjQlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gIH1cbiAgMjYlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAwLjVweCkgcm90YXRlKDAuNWRlZyk7XG4gIH1cbiAgMjglIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAwLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gIH1cbiAgMzAlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICB9XG4gIDMyJSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMS41cHgpIHJvdGF0ZSgtMC41ZGVnKTtcbiAgfVxuICAzNCUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDEuNXB4KSByb3RhdGUoLTAuNWRlZyk7XG4gIH1cbiAgMzYlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICB9XG4gIDM4JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMS41cHgpIHJvdGF0ZSgtMS41ZGVnKTtcbiAgfVxuICA0MCUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDIuNWRlZyk7XG4gIH1cbiAgNDIlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAyLjVweCkgcm90YXRlKC0xLjVkZWcpO1xuICB9XG4gIDQ0JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMS41cHgpIHJvdGF0ZSgwLjVkZWcpO1xuICB9XG4gIDQ2JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTEuNXB4KSByb3RhdGUoMi41ZGVnKTtcbiAgfVxuICA0OCUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDAuNWRlZyk7XG4gIH1cbiAgNTAlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAwLjVweCkgcm90YXRlKDAuNWRlZyk7XG4gIH1cbiAgNTIlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAyLjVweCkgcm90YXRlKDIuNWRlZyk7XG4gIH1cbiAgNTQlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMS41cHgpIHJvdGF0ZSgxLjVkZWcpO1xuICB9XG4gIDU2JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMi41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICB9XG4gIDU4JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMC41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICB9XG4gIDYwJSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMi41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICB9XG4gIDYyJSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTAuNXB4KSByb3RhdGUoMi41ZGVnKTtcbiAgfVxuICA2NCUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gIH1cbiAgNjYlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKC0wLjVkZWcpO1xuICB9XG4gIDY4JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTEuNXB4KSByb3RhdGUoLTAuNWRlZyk7XG4gIH1cbiAgNzAlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKDAuNWRlZyk7XG4gIH1cbiAgNzIlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAyLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gIH1cbiAgNzQlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgwLjVkZWcpO1xuICB9XG4gIDc2JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTAuNXB4KSByb3RhdGUoMi41ZGVnKTtcbiAgfVxuICA3OCUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIC0wLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gIH1cbiAgODAlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAxLjVweCkgcm90YXRlKDEuNWRlZyk7XG4gIH1cbiAgODIlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgwLjVkZWcpO1xuICB9XG4gIDg0JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMS41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICB9XG4gIDg2JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTEuNXB4KSByb3RhdGUoLTEuNWRlZyk7XG4gIH1cbiAgODglIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgyLjVkZWcpO1xuICB9XG4gIDkwJSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMi41cHgpIHJvdGF0ZSgtMC41ZGVnKTtcbiAgfVxuICA5MiUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDAuNXB4KSByb3RhdGUoLTAuNWRlZyk7XG4gIH1cbiAgOTQlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAyLjVweCkgcm90YXRlKDAuNWRlZyk7XG4gIH1cbiAgOTYlIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAtMC41cHgpIHJvdGF0ZSgxLjVkZWcpO1xuICB9XG4gIDk4JSB7XG4gICAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgLTEuNXB4KSByb3RhdGUoLTAuNWRlZyk7XG4gIH1cbiAgMCUsXG4gIDEwMCUge1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKDAsIDApIHJvdGF0ZSgwZGVnKTtcbiAgfVxufVxuLmRwbGF5ZXIge1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHVzZXItc2VsZWN0OiBub25lO1xuICBsaW5lLWhlaWdodDogMTtcbn1cbi5kcGxheWVyICoge1xuICBib3gtc2l6aW5nOiBjb250ZW50LWJveDtcbn1cbi5kcGxheWVyIHN2ZyB7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG59XG4uZHBsYXllciBzdmcgcGF0aCxcbi5kcGxheWVyIHN2ZyBjaXJjbGUge1xuICBmaWxsOiAjZmZmO1xufVxuLmRwbGF5ZXI6LXdlYmtpdC1mdWxsLXNjcmVlbiB7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG4gIGJhY2tncm91bmQ6ICMwMDA7XG4gIHBvc2l0aW9uOiBmaXhlZDtcbiAgei1pbmRleDogMTAwMDAwO1xuICBsZWZ0OiAwO1xuICB0b3A6IDA7XG4gIG1hcmdpbjogMDtcbiAgcGFkZGluZzogMDtcbiAgdHJhbnNmb3JtOiB0cmFuc2xhdGUoMCwgMCk7XG59XG4uZHBsYXllci5kcGxheWVyLW5vLWRhbm1ha3UgLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zZXR0aW5nIC5kcGxheWVyLXNldHRpbmctYm94IC5kcGxheWVyLXNldHRpbmctc2hvd2Rhbixcbi5kcGxheWVyLmRwbGF5ZXItbm8tZGFubWFrdSAuZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXNldHRpbmcgLmRwbGF5ZXItc2V0dGluZy1ib3ggLmRwbGF5ZXItc2V0dGluZy1kYW5tYWt1LFxuLmRwbGF5ZXIuZHBsYXllci1uby1kYW5tYWt1IC5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWJveCAuZHBsYXllci1zZXR0aW5nLWRhbnVubGltaXQge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXIuZHBsYXllci1uby1kYW5tYWt1IC5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItY29tbWVudCB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uZHBsYXllci5kcGxheWVyLW5vLWRhbm1ha3UgLmRwbGF5ZXItZGFubWFrdSB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uZHBsYXllci5kcGxheWVyLWxpdmUgLmRwbGF5ZXItdGltZSB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uZHBsYXllci5kcGxheWVyLWxpdmUgLmRwbGF5ZXItYmFyLXdyYXAge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXIuZHBsYXllci1saXZlIC5kcGxheWVyLXNldHRpbmctc3BlZWQge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXIuZHBsYXllci1saXZlIC5kcGxheWVyLXNldHRpbmctbG9vcCB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uZHBsYXllci5kcGxheWVyLWxpdmUuZHBsYXllci1uby1kYW5tYWt1IC5kcGxheWVyLXNldHRpbmcge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXIuZHBsYXllci1hcnJvdyAuZHBsYXllci1kYW5tYWt1IHtcbiAgZm9udC1zaXplOiAxOHB4O1xufVxuLmRwbGF5ZXIuZHBsYXllci1hcnJvdyAuZHBsYXllci1pY29uIHtcbiAgbWFyZ2luOiAwIC0zcHg7XG59XG4uZHBsYXllci5kcGxheWVyLXBsYXlpbmcgLmRwbGF5ZXItZGFubWFrdSAuZHBsYXllci1kYW5tYWt1LW1vdmUge1xuICBhbmltYXRpb24tcGxheS1zdGF0ZTogcnVubmluZztcbn1cbkBtZWRpYSAobWluLXdpZHRoOiA5MDBweCkge1xuICAuZHBsYXllci5kcGxheWVyLXBsYXlpbmcgLmRwbGF5ZXItY29udHJvbGxlci1tYXNrIHtcbiAgICBvcGFjaXR5OiAwO1xuICB9XG4gIC5kcGxheWVyLmRwbGF5ZXItcGxheWluZyAuZHBsYXllci1jb250cm9sbGVyIHtcbiAgICBvcGFjaXR5OiAwO1xuICB9XG4gIC5kcGxheWVyLmRwbGF5ZXItcGxheWluZzpob3ZlciAuZHBsYXllci1jb250cm9sbGVyLW1hc2sge1xuICAgIG9wYWNpdHk6IDE7XG4gIH1cbiAgLmRwbGF5ZXIuZHBsYXllci1wbGF5aW5nOmhvdmVyIC5kcGxheWVyLWNvbnRyb2xsZXIge1xuICAgIG9wYWNpdHk6IDE7XG4gIH1cbn1cbi5kcGxheWVyLmRwbGF5ZXItbG9hZGluZyAuZHBsYXllci1iZXplbCAuZGlwbGF5ZXItbG9hZGluZy1pY29uIHtcbiAgZGlzcGxheTogYmxvY2s7XG59XG4uZHBsYXllci5kcGxheWVyLWxvYWRpbmcgLmRwbGF5ZXItZGFubWFrdSxcbi5kcGxheWVyLmRwbGF5ZXItcGF1c2VkIC5kcGxheWVyLWRhbm1ha3UsXG4uZHBsYXllci5kcGxheWVyLWxvYWRpbmcgLmRwbGF5ZXItZGFubWFrdS1tb3ZlLFxuLmRwbGF5ZXIuZHBsYXllci1wYXVzZWQgLmRwbGF5ZXItZGFubWFrdS1tb3ZlIHtcbiAgYW5pbWF0aW9uLXBsYXktc3RhdGU6IHBhdXNlZDtcbn1cbi5kcGxheWVyLmRwbGF5ZXItaGlkZS1jb250cm9sbGVyIHtcbiAgY3Vyc29yOiBub25lO1xufVxuLmRwbGF5ZXIuZHBsYXllci1oaWRlLWNvbnRyb2xsZXIgLmRwbGF5ZXItY29udHJvbGxlci1tYXNrIHtcbiAgb3BhY2l0eTogMDtcbiAgdHJhbnNmb3JtOiB0cmFuc2xhdGVZKDEwMCUpO1xufVxuLmRwbGF5ZXIuZHBsYXllci1oaWRlLWNvbnRyb2xsZXIgLmRwbGF5ZXItY29udHJvbGxlciB7XG4gIG9wYWNpdHk6IDA7XG4gIHRyYW5zZm9ybTogdHJhbnNsYXRlWSgxMDAlKTtcbn1cbi5kcGxheWVyLmRwbGF5ZXItc2hvdy1jb250cm9sbGVyIC5kcGxheWVyLWNvbnRyb2xsZXItbWFzayB7XG4gIG9wYWNpdHk6IDE7XG59XG4uZHBsYXllci5kcGxheWVyLXNob3ctY29udHJvbGxlciAuZHBsYXllci1jb250cm9sbGVyIHtcbiAgb3BhY2l0eTogMTtcbn1cbi5kcGxheWVyLmRwbGF5ZXItZnVsbGVkIHtcbiAgcG9zaXRpb246IGZpeGVkO1xuICB6LWluZGV4OiAxMDAwMDA7XG4gIGxlZnQ6IDA7XG4gIHRvcDogMDtcbiAgd2lkdGg6IDEwMCUgIWltcG9ydGFudDtcbiAgaGVpZ2h0OiAxMDAlICFpbXBvcnRhbnQ7XG59XG4uZHBsYXllci5kcGxheWVyLW1vYmlsZSAuZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXZvbHVtZSxcbi5kcGxheWVyLmRwbGF5ZXItbW9iaWxlIC5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItY2FtZXJhLWljb24sXG4uZHBsYXllci5kcGxheWVyLW1vYmlsZSAuZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLWFpcnBsYXktaWNvbixcbi5kcGxheWVyLmRwbGF5ZXItbW9iaWxlIC5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItY2hyb21lY2FzdC1pY29uLFxuLmRwbGF5ZXIuZHBsYXllci1tb2JpbGUgLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1wbGF5LWljb24ge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXIuZHBsYXllci1tb2JpbGUgLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1mdWxsIC5kcGxheWVyLWZ1bGwtaW4taWNvbiB7XG4gIHBvc2l0aW9uOiBzdGF0aWM7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbn1cbi5kcGxheWVyLmRwbGF5ZXItbW9iaWxlIC5kcGxheWVyLWJhci10aW1lIHtcbiAgZGlzcGxheTogbm9uZTtcbn1cbi5kcGxheWVyLmRwbGF5ZXItbW9iaWxlLmRwbGF5ZXItaGlkZS1jb250cm9sbGVyIC5kcGxheWVyLW1vYmlsZS1wbGF5IHtcbiAgZGlzcGxheTogbm9uZTtcbn1cbi5kcGxheWVyLmRwbGF5ZXItbW9iaWxlIC5kcGxheWVyLW1vYmlsZS1wbGF5IHtcbiAgZGlzcGxheTogYmxvY2s7XG59XG4uZHBsYXllci13ZWItZnVsbHNjcmVlbi1maXgge1xuICBwb3NpdGlvbjogZml4ZWQ7XG4gIHRvcDogMDtcbiAgbGVmdDogMDtcbiAgbWFyZ2luOiAwO1xuICBwYWRkaW5nOiAwO1xufVxuW2RhdGEtYmFsbG9vbl06YmVmb3JlIHtcbiAgZGlzcGxheTogbm9uZTtcbn1cbltkYXRhLWJhbGxvb25dOmFmdGVyIHtcbiAgcGFkZGluZzogMC4zZW0gMC43ZW07XG4gIGJhY2tncm91bmQ6IHJnYmEoMTcsIDE3LCAxNywgMC43KTtcbn1cbltkYXRhLWJhbGxvb25dW2RhdGEtYmFsbG9vbi1wb3M9XCJ1cFwiXTphZnRlciB7XG4gIG1hcmdpbi1ib3R0b206IDA7XG59XG4uZHBsYXllci1iZXplbCB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgbGVmdDogMDtcbiAgcmlnaHQ6IDA7XG4gIHRvcDogMDtcbiAgYm90dG9tOiAwO1xuICBmb250LXNpemU6IDIycHg7XG4gIGNvbG9yOiAjZmZmO1xuICBwb2ludGVyLWV2ZW50czogbm9uZTtcbn1cbi5kcGxheWVyLWJlemVsIC5kcGxheWVyLWJlemVsLWljb24ge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHRvcDogNTAlO1xuICBsZWZ0OiA1MCU7XG4gIG1hcmdpbjogLTI2cHggMCAwIC0yNnB4O1xuICBoZWlnaHQ6IDUycHg7XG4gIHdpZHRoOiA1MnB4O1xuICBwYWRkaW5nOiAxMnB4O1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBiYWNrZ3JvdW5kOiByZ2JhKDAsIDAsIDAsIDAuNSk7XG4gIGJvcmRlci1yYWRpdXM6IDUwJTtcbiAgb3BhY2l0eTogMDtcbiAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG59XG4uZHBsYXllci1iZXplbCAuZHBsYXllci1iZXplbC1pY29uLmRwbGF5ZXItYmV6ZWwtdHJhbnNpdGlvbiB7XG4gIGFuaW1hdGlvbjogYmV6ZWwtaGlkZSAwLjVzIGxpbmVhcjtcbn1cbkBrZXlmcmFtZXMgYmV6ZWwtaGlkZSB7XG4gIGZyb20ge1xuICAgIG9wYWNpdHk6IDE7XG4gICAgdHJhbnNmb3JtOiBzY2FsZSgxKTtcbiAgfVxuICB0byB7XG4gICAgb3BhY2l0eTogMDtcbiAgICB0cmFuc2Zvcm06IHNjYWxlKDIpO1xuICB9XG59XG4uZHBsYXllci1iZXplbCAuZHBsYXllci1kYW5sb2FkaW5nIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IDUwJTtcbiAgbWFyZ2luLXRvcDogLTdweDtcbiAgd2lkdGg6IDEwMCU7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgZm9udC1zaXplOiAxNHB4O1xuICBsaW5lLWhlaWdodDogMTRweDtcbiAgYW5pbWF0aW9uOiBteS1mYWNlIDVzIGluZmluaXRlIGVhc2UtaW4tb3V0O1xufVxuLmRwbGF5ZXItYmV6ZWwgLmRpcGxheWVyLWxvYWRpbmctaWNvbiB7XG4gIGRpc3BsYXk6IG5vbmU7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiA1MCU7XG4gIGxlZnQ6IDUwJTtcbiAgbWFyZ2luOiAtMThweCAwIDAgLTE4cHg7XG4gIGhlaWdodDogMzZweDtcbiAgd2lkdGg6IDM2cHg7XG4gIHBvaW50ZXItZXZlbnRzOiBub25lO1xufVxuLmRwbGF5ZXItYmV6ZWwgLmRpcGxheWVyLWxvYWRpbmctaWNvbiAuZGlwbGF5ZXItbG9hZGluZy1oaWRlIHtcbiAgZGlzcGxheTogbm9uZTtcbn1cbi5kcGxheWVyLWJlemVsIC5kaXBsYXllci1sb2FkaW5nLWljb24gLmRpcGxheWVyLWxvYWRpbmctZG90IHtcbiAgYW5pbWF0aW9uOiBkaXBsYXllci1sb2FkaW5nLWRvdC1mYWRlIDAuOHMgZWFzZSBpbmZpbml0ZTtcbiAgb3BhY2l0eTogMDtcbiAgdHJhbnNmb3JtLW9yaWdpbjogNHB4IDRweDtcbn1cbi5kcGxheWVyLWJlemVsIC5kaXBsYXllci1sb2FkaW5nLWljb24gLmRpcGxheWVyLWxvYWRpbmctZG90LmRpcGxheWVyLWxvYWRpbmctZG90LTEge1xuICBhbmltYXRpb24tZGVsYXk6IDAuMXM7XG59XG4uZHBsYXllci1iZXplbCAuZGlwbGF5ZXItbG9hZGluZy1pY29uIC5kaXBsYXllci1sb2FkaW5nLWRvdC5kaXBsYXllci1sb2FkaW5nLWRvdC0yIHtcbiAgYW5pbWF0aW9uLWRlbGF5OiAwLjJzO1xufVxuLmRwbGF5ZXItYmV6ZWwgLmRpcGxheWVyLWxvYWRpbmctaWNvbiAuZGlwbGF5ZXItbG9hZGluZy1kb3QuZGlwbGF5ZXItbG9hZGluZy1kb3QtMyB7XG4gIGFuaW1hdGlvbi1kZWxheTogMC4zcztcbn1cbi5kcGxheWVyLWJlemVsIC5kaXBsYXllci1sb2FkaW5nLWljb24gLmRpcGxheWVyLWxvYWRpbmctZG90LmRpcGxheWVyLWxvYWRpbmctZG90LTQge1xuICBhbmltYXRpb24tZGVsYXk6IDAuNHM7XG59XG4uZHBsYXllci1iZXplbCAuZGlwbGF5ZXItbG9hZGluZy1pY29uIC5kaXBsYXllci1sb2FkaW5nLWRvdC5kaXBsYXllci1sb2FkaW5nLWRvdC01IHtcbiAgYW5pbWF0aW9uLWRlbGF5OiAwLjVzO1xufVxuLmRwbGF5ZXItYmV6ZWwgLmRpcGxheWVyLWxvYWRpbmctaWNvbiAuZGlwbGF5ZXItbG9hZGluZy1kb3QuZGlwbGF5ZXItbG9hZGluZy1kb3QtNiB7XG4gIGFuaW1hdGlvbi1kZWxheTogMC42cztcbn1cbi5kcGxheWVyLWJlemVsIC5kaXBsYXllci1sb2FkaW5nLWljb24gLmRpcGxheWVyLWxvYWRpbmctZG90LmRpcGxheWVyLWxvYWRpbmctZG90LTcge1xuICBhbmltYXRpb24tZGVsYXk6IDAuN3M7XG59XG5Aa2V5ZnJhbWVzIGRpcGxheWVyLWxvYWRpbmctZG90LWZhZGUge1xuICAwJSB7XG4gICAgb3BhY2l0eTogMC43O1xuICAgIHRyYW5zZm9ybTogc2NhbGUoMS4yLCAxLjIpO1xuICB9XG4gIDUwJSB7XG4gICAgb3BhY2l0eTogMC4yNTtcbiAgICB0cmFuc2Zvcm06IHNjYWxlKDAuOSwgMC45KTtcbiAgfVxuICB0byB7XG4gICAgb3BhY2l0eTogMC4yNTtcbiAgICB0cmFuc2Zvcm06IHNjYWxlKDAuODUsIDAuODUpO1xuICB9XG59XG4uZHBsYXllci1jb250cm9sbGVyLW1hc2sge1xuICBiYWNrZ3JvdW5kOiB1cmwoZGF0YTppbWFnZS9wbmc7YmFzZTY0LGlWQk9SdzBLR2dvQUFBQU5TVWhFVWdBQUFBRUFBQURHQ0FZQUFBQVQrT3FGQUFBQWRrbEVRVlFvejQyUVFRN0FJQWdFRi9UL0Qra2JxL1JXQWxuUXl5YXpBNGFvQUI0RnNCU0EvYkZqdUYxRU9MN1ZicklyQnV1c21ydDRaWk9SZmI2ZWhiV2RuUkhFSWlJVGFFVUthNUVKcVVha1JTYUVZQkpTQ1kyZEVzdFFZN0F1eGFod1hGcnZabVdsMnJoNEpaMDd6OWRMdGVzZk5qNXEwRlUzQTVPYmJ3QUFBQUJKUlU1RXJrSmdnZz09KSByZXBlYXQteCBib3R0b207XG4gIGhlaWdodDogOThweDtcbiAgd2lkdGg6IDEwMCU7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgYm90dG9tOiAwO1xuICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgYm90dG9tOiAwO1xuICBsZWZ0OiAwO1xuICByaWdodDogMDtcbiAgaGVpZ2h0OiA0MXB4O1xuICBwYWRkaW5nOiAwIDIwcHg7XG4gIHVzZXItc2VsZWN0OiBub25lO1xuICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlO1xufVxuLmRwbGF5ZXItY29udHJvbGxlci5kcGxheWVyLWNvbnRyb2xsZXItY29tbWVudCAuZHBsYXllci1pY29ucyB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uZHBsYXllci1jb250cm9sbGVyLmRwbGF5ZXItY29udHJvbGxlci1jb21tZW50IC5kcGxheWVyLWljb25zLmRwbGF5ZXItY29tbWVudC1ib3gge1xuICBkaXNwbGF5OiBibG9jaztcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItYmFyLXdyYXAge1xuICBwYWRkaW5nOiA1cHggMDtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGJvdHRvbTogMzNweDtcbiAgd2lkdGg6IGNhbGMoMTAwJSAtIDQwcHgpO1xuICBoZWlnaHQ6IDNweDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItYmFyLXdyYXA6aG92ZXIgLmRwbGF5ZXItYmFyIC5kcGxheWVyLXBsYXllZCAuZHBsYXllci10aHVtYiB7XG4gIHRyYW5zZm9ybTogc2NhbGUoMSk7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWJhci13cmFwOmhvdmVyIC5kcGxheWVyLWhpZ2hsaWdodCB7XG4gIGRpc3BsYXk6IGJsb2NrO1xuICB3aWR0aDogOHB4O1xuICB0cmFuc2Zvcm06IHRyYW5zbGF0ZVgoLTRweCk7XG4gIHRvcDogNHB4O1xuICBoZWlnaHQ6IDQwJTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItYmFyLXdyYXAgLmRwbGF5ZXItaGlnaGxpZ2h0IHtcbiAgei1pbmRleDogMTI7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiA1cHg7XG4gIHdpZHRoOiA2cHg7XG4gIGhlaWdodDogMjAlO1xuICBib3JkZXItcmFkaXVzOiA2cHg7XG4gIGJhY2tncm91bmQtY29sb3I6ICNmZmY7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgdHJhbnNmb3JtOiB0cmFuc2xhdGVYKC0zcHgpO1xuICB0cmFuc2l0aW9uOiBhbGwgMC4ycyBlYXNlLWluLW91dDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItYmFyLXdyYXAgLmRwbGF5ZXItaGlnaGxpZ2h0OmhvdmVyIC5kcGxheWVyLWhpZ2hsaWdodC10ZXh0IHtcbiAgZGlzcGxheTogYmxvY2s7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWJhci13cmFwIC5kcGxheWVyLWhpZ2hsaWdodDpob3ZlciB+IC5kcGxheWVyLWJhci1wcmV2aWV3IHtcbiAgb3BhY2l0eTogMDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItYmFyLXdyYXAgLmRwbGF5ZXItaGlnaGxpZ2h0OmhvdmVyIH4gLmRwbGF5ZXItYmFyLXRpbWUge1xuICBvcGFjaXR5OiAwO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1iYXItd3JhcCAuZHBsYXllci1oaWdobGlnaHQgLmRwbGF5ZXItaGlnaGxpZ2h0LXRleHQge1xuICBkaXNwbGF5OiBub25lO1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGxlZnQ6IDUwJTtcbiAgdG9wOiAtMjRweDtcbiAgcGFkZGluZzogNXB4IDhweDtcbiAgYmFja2dyb3VuZC1jb2xvcjogcmdiYSgwLCAwLCAwLCAwLjYyKTtcbiAgY29sb3I6ICNmZmY7XG4gIGJvcmRlci1yYWRpdXM6IDRweDtcbiAgZm9udC1zaXplOiAxMnB4O1xuICB3aGl0ZS1zcGFjZTogbm93cmFwO1xuICB0cmFuc2Zvcm06IHRyYW5zbGF0ZVgoLTUwJSk7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWJhci13cmFwIC5kcGxheWVyLWJhci1wcmV2aWV3IHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBiYWNrZ3JvdW5kOiAjZmZmO1xuICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgZGlzcGxheTogbm9uZTtcbiAgYmFja2dyb3VuZC1zaXplOiAxNjAwMHB4IDEwMCU7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWJhci13cmFwIC5kcGxheWVyLWJhci1wcmV2aWV3LWNhbnZhcyB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgd2lkdGg6IDEwMCU7XG4gIGhlaWdodDogMTAwJTtcbiAgei1pbmRleDogMTtcbiAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWJhci13cmFwIC5kcGxheWVyLWJhci10aW1lIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBsZWZ0OiAwcHg7XG4gIHRvcDogLTIwcHg7XG4gIGJvcmRlci1yYWRpdXM6IDRweDtcbiAgcGFkZGluZzogNXB4IDdweDtcbiAgYmFja2dyb3VuZC1jb2xvcjogcmdiYSgwLCAwLCAwLCAwLjYyKTtcbiAgY29sb3I6ICNmZmY7XG4gIGZvbnQtc2l6ZTogMTJweDtcbiAgdGV4dC1hbGlnbjogY2VudGVyO1xuICBvcGFjaXR5OiAxO1xuICB0cmFuc2l0aW9uOiBvcGFjaXR5IDAuMXMgZWFzZS1pbi1vdXQ7XG4gIHdvcmQtd3JhcDogbm9ybWFsO1xuICB3b3JkLWJyZWFrOiBub3JtYWw7XG4gIHotaW5kZXg6IDI7XG4gIHBvaW50ZXItZXZlbnRzOiBub25lO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1iYXItd3JhcCAuZHBsYXllci1iYXItdGltZS5oaWRkZW4ge1xuICBvcGFjaXR5OiAwO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1iYXItd3JhcCAuZHBsYXllci1iYXIge1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gIGhlaWdodDogM3B4O1xuICB3aWR0aDogMTAwJTtcbiAgYmFja2dyb3VuZDogcmdiYSgyNTUsIDI1NSwgMjU1LCAwLjIpO1xuICBjdXJzb3I6IHBvaW50ZXI7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWJhci13cmFwIC5kcGxheWVyLWJhciAuZHBsYXllci1sb2FkZWQge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGxlZnQ6IDA7XG4gIHRvcDogMDtcbiAgYm90dG9tOiAwO1xuICBiYWNrZ3JvdW5kOiByZ2JhKDI1NSwgMjU1LCAyNTUsIDAuNCk7XG4gIGhlaWdodDogM3B4O1xuICB0cmFuc2l0aW9uOiBhbGwgMC41cyBlYXNlO1xuICB3aWxsLWNoYW5nZTogd2lkdGg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWJhci13cmFwIC5kcGxheWVyLWJhciAuZHBsYXllci1wbGF5ZWQge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGxlZnQ6IDA7XG4gIHRvcDogMDtcbiAgYm90dG9tOiAwO1xuICBoZWlnaHQ6IDNweDtcbiAgd2lsbC1jaGFuZ2U6IHdpZHRoO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1iYXItd3JhcCAuZHBsYXllci1iYXIgLmRwbGF5ZXItcGxheWVkIC5kcGxheWVyLXRodW1iIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IDA7XG4gIHJpZ2h0OiA1cHg7XG4gIG1hcmdpbi10b3A6IC00cHg7XG4gIG1hcmdpbi1yaWdodDogLTEwcHg7XG4gIGhlaWdodDogMTFweDtcbiAgd2lkdGg6IDExcHg7XG4gIGJvcmRlci1yYWRpdXM6IDUwJTtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlLWluLW91dDtcbiAgdHJhbnNmb3JtOiBzY2FsZSgwKTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMge1xuICBoZWlnaHQ6IDM4cHg7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgYm90dG9tOiAwO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IHtcbiAgZGlzcGxheTogbm9uZTtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlLWluLW91dDtcbiAgei1pbmRleDogMjtcbiAgaGVpZ2h0OiAzOHB4O1xuICBib3R0b206IDA7XG4gIGxlZnQ6IDIwcHg7XG4gIHJpZ2h0OiAyMHB4O1xuICBjb2xvcjogI2ZmZjtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMuZHBsYXllci1jb21tZW50LWJveCAuZHBsYXllci1pY29uIHtcbiAgcGFkZGluZzogN3B4O1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1pY29uIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBsZWZ0OiAwO1xuICB0b3A6IDA7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zLmRwbGF5ZXItY29tbWVudC1ib3ggLmRwbGF5ZXItc2VuZC1pY29uIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICByaWdodDogMDtcbiAgdG9wOiAwO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1ib3gge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGJhY2tncm91bmQ6IHJnYmEoMjgsIDI4LCAyOCwgMC45KTtcbiAgYm90dG9tOiA0MXB4O1xuICBsZWZ0OiAwO1xuICBib3gtc2hhZG93OiAwIDAgMjVweCByZ2JhKDAsIDAsIDAsIDAuMyk7XG4gIGJvcmRlci1yYWRpdXM6IDRweDtcbiAgcGFkZGluZzogMTBweCAxMHB4IDE2cHg7XG4gIGZvbnQtc2l6ZTogMTRweDtcbiAgd2lkdGg6IDIwNHB4O1xuICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlLWluLW91dDtcbiAgdHJhbnNmb3JtOiBzY2FsZSgwKTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMuZHBsYXllci1jb21tZW50LWJveCAuZHBsYXllci1jb21tZW50LXNldHRpbmctYm94LmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLW9wZW4ge1xuICB0cmFuc2Zvcm06IHNjYWxlKDEpO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1ib3ggaW5wdXRbdHlwZT1yYWRpb10ge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1ib3ggbGFiZWwge1xuICBjdXJzb3I6IHBvaW50ZXI7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zLmRwbGF5ZXItY29tbWVudC1ib3ggLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLWJveCAuZHBsYXllci1jb21tZW50LXNldHRpbmctdGl0bGUge1xuICBmb250LXNpemU6IDEzcHg7XG4gIGNvbG9yOiAjZmZmO1xuICBsaW5lLWhlaWdodDogMzBweDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMuZHBsYXllci1jb21tZW50LWJveCAuZHBsYXllci1jb21tZW50LXNldHRpbmctYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy10eXBlIHtcbiAgZm9udC1zaXplOiAwO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1ib3ggLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLXR5cGUgLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLXRpdGxlIHtcbiAgbWFyZ2luLWJvdHRvbTogNnB4O1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1ib3ggLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLXR5cGUgbGFiZWw6bnRoLWNoaWxkKDIpIHNwYW4ge1xuICBib3JkZXItcmFkaXVzOiA0cHggMCAwIDRweDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMuZHBsYXllci1jb21tZW50LWJveCAuZHBsYXllci1jb21tZW50LXNldHRpbmctYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy10eXBlIGxhYmVsOm50aC1jaGlsZCg0KSBzcGFuIHtcbiAgYm9yZGVyLXJhZGl1czogMCA0cHggNHB4IDA7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zLmRwbGF5ZXItY29tbWVudC1ib3ggLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLWJveCAuZHBsYXllci1jb21tZW50LXNldHRpbmctdHlwZSBzcGFuIHtcbiAgd2lkdGg6IDMzJTtcbiAgcGFkZGluZzogNHB4IDZweDtcbiAgbGluZS1oZWlnaHQ6IDE2cHg7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgZm9udC1zaXplOiAxMnB4O1xuICBjb2xvcjogI2ZmZjtcbiAgYm9yZGVyOiAxcHggc29saWQgI2ZmZjtcbiAgbWFyZ2luLXJpZ2h0OiAtMXB4O1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gIGN1cnNvcjogcG9pbnRlcjtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMuZHBsYXllci1jb21tZW50LWJveCAuZHBsYXllci1jb21tZW50LXNldHRpbmctYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy10eXBlIGlucHV0OmNoZWNrZWQgKyBzcGFuIHtcbiAgYmFja2dyb3VuZDogI0U0RTRFNjtcbiAgY29sb3I6ICMxYzFjMWM7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zLmRwbGF5ZXItY29tbWVudC1ib3ggLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLWJveCAuZHBsYXllci1jb21tZW50LXNldHRpbmctY29sb3Ige1xuICBmb250LXNpemU6IDA7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zLmRwbGF5ZXItY29tbWVudC1ib3ggLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLWJveCAuZHBsYXllci1jb21tZW50LXNldHRpbmctY29sb3IgbGFiZWwge1xuICBmb250LXNpemU6IDA7XG4gIHBhZGRpbmc6IDZweDtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1ib3ggLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLWNvbG9yIHNwYW4ge1xuICB3aWR0aDogMjJweDtcbiAgaGVpZ2h0OiAyMnB4O1xuICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gIGJvcmRlci1yYWRpdXM6IDUwJTtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgY3Vyc29yOiBwb2ludGVyO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1ib3ggLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLWNvbG9yIHNwYW46aG92ZXIge1xuICBhbmltYXRpb246IG15LWZhY2UgNXMgaW5maW5pdGUgZWFzZS1pbi1vdXQ7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zLmRwbGF5ZXItY29tbWVudC1ib3ggLmRwbGF5ZXItY29tbWVudC1pbnB1dCB7XG4gIG91dGxpbmU6IG5vbmU7XG4gIGJvcmRlcjogbm9uZTtcbiAgcGFkZGluZzogOHB4IDMxcHg7XG4gIGZvbnQtc2l6ZTogMTRweDtcbiAgbGluZS1oZWlnaHQ6IDE4cHg7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgYm9yZGVyLXJhZGl1czogNHB4O1xuICBiYWNrZ3JvdW5kOiBub25lO1xuICBtYXJnaW46IDA7XG4gIGhlaWdodDogMTAwJTtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgd2lkdGg6IDEwMCU7XG4gIGNvbG9yOiAjZmZmO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWNvbW1lbnQtYm94IC5kcGxheWVyLWNvbW1lbnQtaW5wdXQ6OnBsYWNlaG9sZGVyIHtcbiAgY29sb3I6ICNmZmY7XG4gIG9wYWNpdHk6IDAuODtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMuZHBsYXllci1jb21tZW50LWJveCAuZHBsYXllci1jb21tZW50LWlucHV0OjotbXMtY2xlYXIge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWljb25zLWxlZnQgLmRwbGF5ZXItaWNvbiB7XG4gIHBhZGRpbmc6IDdweDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMuZHBsYXllci1pY29ucy1yaWdodCB7XG4gIHJpZ2h0OiAyMHB4O1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucy5kcGxheWVyLWljb25zLXJpZ2h0IC5kcGxheWVyLWljb24ge1xuICBwYWRkaW5nOiA4cHg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXRpbWUsXG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLWxpdmUtYmFkZ2Uge1xuICBsaW5lLWhlaWdodDogMzhweDtcbiAgY29sb3I6ICNlZWU7XG4gIHRleHQtc2hhZG93OiAwIDAgMnB4IHJnYmEoMCwgMCwgMCwgMC41KTtcbiAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbiAgZm9udC1zaXplOiAxM3B4O1xuICBjdXJzb3I6IGRlZmF1bHQ7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLWxpdmUtZG90IHtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICB3aWR0aDogNnB4O1xuICBoZWlnaHQ6IDZweDtcbiAgdmVydGljYWwtYWxpZ246IDQlO1xuICBtYXJnaW4tcmlnaHQ6IDVweDtcbiAgY29udGVudDogJyc7XG4gIGJvcmRlci1yYWRpdXM6IDZweDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItaWNvbiB7XG4gIHdpZHRoOiA0MHB4O1xuICBoZWlnaHQ6IDEwMCU7XG4gIGJvcmRlcjogbm9uZTtcbiAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG4gIG91dGxpbmU6IG5vbmU7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1pY29uIC5kcGxheWVyLWljb24tY29udGVudCB7XG4gIHRyYW5zaXRpb246IGFsbCAwLjJzIGVhc2UtaW4tb3V0O1xuICBvcGFjaXR5OiAwLjg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLWljb246aG92ZXIgLmRwbGF5ZXItaWNvbi1jb250ZW50IHtcbiAgb3BhY2l0eTogMTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItaWNvbi5kcGxheWVyLXF1YWxpdHktaWNvbiB7XG4gIGNvbG9yOiAjZmZmO1xuICB3aWR0aDogYXV0bztcbiAgbGluZS1oZWlnaHQ6IDIycHg7XG4gIGZvbnQtc2l6ZTogMTRweDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItaWNvbi5kcGxheWVyLWNvbW1lbnQtaWNvbiB7XG4gIHBhZGRpbmc6IDEwcHggOXB4IDlweDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItaWNvbi5kcGxheWVyLXNldHRpbmctaWNvbiB7XG4gIHBhZGRpbmctdG9wOiA4LjVweDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItaWNvbi5kcGxheWVyLXZvbHVtZS1pY29uIHtcbiAgd2lkdGg6IDQzcHg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXZvbHVtZSB7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIGhlaWdodDogMTAwJTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItdm9sdW1lOmhvdmVyIC5kcGxheWVyLXZvbHVtZS1iYXItd3JhcCAuZHBsYXllci12b2x1bWUtYmFyIHtcbiAgd2lkdGg6IDQ1cHg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXZvbHVtZTpob3ZlciAuZHBsYXllci12b2x1bWUtYmFyLXdyYXAgLmRwbGF5ZXItdm9sdW1lLWJhciAuZHBsYXllci12b2x1bWUtYmFyLWlubmVyIC5kcGxheWVyLXRodW1iIHtcbiAgdHJhbnNmb3JtOiBzY2FsZSgxKTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItdm9sdW1lLmRwbGF5ZXItdm9sdW1lLWFjdGl2ZSAuZHBsYXllci12b2x1bWUtYmFyLXdyYXAgLmRwbGF5ZXItdm9sdW1lLWJhciB7XG4gIHdpZHRoOiA0NXB4O1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci12b2x1bWUuZHBsYXllci12b2x1bWUtYWN0aXZlIC5kcGxheWVyLXZvbHVtZS1iYXItd3JhcCAuZHBsYXllci12b2x1bWUtYmFyIC5kcGxheWVyLXZvbHVtZS1iYXItaW5uZXIgLmRwbGF5ZXItdGh1bWIge1xuICB0cmFuc2Zvcm06IHNjYWxlKDEpO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci12b2x1bWUgLmRwbGF5ZXItdm9sdW1lLWJhci13cmFwIHtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICBtYXJnaW46IDAgMTBweCAwIC01cHg7XG4gIHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG4gIGhlaWdodDogMTAwJTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItdm9sdW1lIC5kcGxheWVyLXZvbHVtZS1iYXItd3JhcCAuZHBsYXllci12b2x1bWUtYmFyIHtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xuICB0b3A6IDE3cHg7XG4gIHdpZHRoOiAwO1xuICBoZWlnaHQ6IDNweDtcbiAgYmFja2dyb3VuZDogI2FhYTtcbiAgdHJhbnNpdGlvbjogYWxsIDAuM3MgZWFzZS1pbi1vdXQ7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXZvbHVtZSAuZHBsYXllci12b2x1bWUtYmFyLXdyYXAgLmRwbGF5ZXItdm9sdW1lLWJhciAuZHBsYXllci12b2x1bWUtYmFyLWlubmVyIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBib3R0b206IDA7XG4gIGxlZnQ6IDA7XG4gIGhlaWdodDogMTAwJTtcbiAgdHJhbnNpdGlvbjogYWxsIDAuMXMgZWFzZTtcbiAgd2lsbC1jaGFuZ2U6IHdpZHRoO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci12b2x1bWUgLmRwbGF5ZXItdm9sdW1lLWJhci13cmFwIC5kcGxheWVyLXZvbHVtZS1iYXIgLmRwbGF5ZXItdm9sdW1lLWJhci1pbm5lciAuZHBsYXllci10aHVtYiB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAwO1xuICByaWdodDogNXB4O1xuICBtYXJnaW4tdG9wOiAtNHB4O1xuICBtYXJnaW4tcmlnaHQ6IC0xMHB4O1xuICBoZWlnaHQ6IDExcHg7XG4gIHdpZHRoOiAxMXB4O1xuICBib3JkZXItcmFkaXVzOiA1MCU7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgdHJhbnNpdGlvbjogYWxsIDAuM3MgZWFzZS1pbi1vdXQ7XG4gIHRyYW5zZm9ybTogc2NhbGUoMCk7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXN1YnRpdGxlLWJ0biB7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgaGVpZ2h0OiAxMDAlO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zdWJ0aXRsZXMge1xuICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gIGhlaWdodDogMTAwJTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc3VidGl0bGVzIC5kcGxheWVyLXN1YnRpdGxlcy1ib3gge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHJpZ2h0OiAwO1xuICBib3R0b206IDUwcHg7XG4gIHRyYW5zZm9ybTogc2NhbGUoMCk7XG4gIHdpZHRoOiBmaXQtY29udGVudDtcbiAgbWF4LXdpZHRoOiAyNDBweDtcbiAgbWluLXdpZHRoOiAxMjBweDtcbiAgYm9yZGVyLXJhZGl1czogMnB4O1xuICBiYWNrZ3JvdW5kOiByZ2JhKDI4LCAyOCwgMjgsIDAuOSk7XG4gIHBhZGRpbmc6IDdweCAwO1xuICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlLWluLW91dDtcbiAgb3ZlcmZsb3c6IGF1dG87XG4gIHotaW5kZXg6IDI7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXN1YnRpdGxlcyAuZHBsYXllci1zdWJ0aXRsZXMtYm94LmRwbGF5ZXItc3VidGl0bGVzLXBhbmVsIHtcbiAgZGlzcGxheTogYmxvY2s7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXN1YnRpdGxlcyAuZHBsYXllci1zdWJ0aXRsZXMtYm94LmRwbGF5ZXItc3VidGl0bGVzLWJveC1vcGVuIHtcbiAgdHJhbnNmb3JtOiBzY2FsZSgxKTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc3VidGl0bGVzIC5kcGxheWVyLXN1YnRpdGxlcy1pdGVtIHtcbiAgaGVpZ2h0OiAzMHB4O1xuICBwYWRkaW5nOiA1cHggMTBweDtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXN1YnRpdGxlcyAuZHBsYXllci1zdWJ0aXRsZXMtaXRlbTpob3ZlciB7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEoMjU1LCAyNTUsIDI1NSwgMC4xKTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyB7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgaGVpZ2h0OiAxMDAlO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zZXR0aW5nIC5kcGxheWVyLXNldHRpbmctYm94IHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICByaWdodDogMDtcbiAgYm90dG9tOiA1MHB4O1xuICB0cmFuc2Zvcm06IHNjYWxlKDApO1xuICB3aWR0aDogMTUwcHg7XG4gIGJvcmRlci1yYWRpdXM6IDJweDtcbiAgYmFja2dyb3VuZDogcmdiYSgyOCwgMjgsIDI4LCAwLjkpO1xuICBwYWRkaW5nOiA3cHggMDtcbiAgdHJhbnNpdGlvbjogYWxsIDAuM3MgZWFzZS1pbi1vdXQ7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIHotaW5kZXg6IDI7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXNldHRpbmcgLmRwbGF5ZXItc2V0dGluZy1ib3ggPiBkaXYge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zZXR0aW5nIC5kcGxheWVyLXNldHRpbmctYm94ID4gZGl2LmRwbGF5ZXItc2V0dGluZy1vcmlnaW4tcGFuZWwge1xuICBkaXNwbGF5OiBibG9jaztcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWJveC5kcGxheWVyLXNldHRpbmctYm94LW9wZW4ge1xuICB0cmFuc2Zvcm06IHNjYWxlKDEpO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zZXR0aW5nIC5kcGxheWVyLXNldHRpbmctYm94LmRwbGF5ZXItc2V0dGluZy1ib3gtbmFycm93IHtcbiAgd2lkdGg6IDcwcHg7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWJveC5kcGxheWVyLXNldHRpbmctYm94LXNwZWVkIC5kcGxheWVyLXNldHRpbmctb3JpZ2luLXBhbmVsIHtcbiAgZGlzcGxheTogbm9uZTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWJveC5kcGxheWVyLXNldHRpbmctYm94LXNwZWVkIC5kcGxheWVyLXNldHRpbmctc3BlZWQtcGFuZWwge1xuICBkaXNwbGF5OiBibG9jaztcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWl0ZW0sXG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXNldHRpbmcgLmRwbGF5ZXItc2V0dGluZy1zcGVlZC1pdGVtIHtcbiAgaGVpZ2h0OiAzMHB4O1xuICBwYWRkaW5nOiA1cHggMTBweDtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBwb3NpdGlvbjogcmVsYXRpdmU7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXNldHRpbmcgLmRwbGF5ZXItc2V0dGluZy1pdGVtOmhvdmVyLFxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zZXR0aW5nIC5kcGxheWVyLXNldHRpbmctc3BlZWQtaXRlbTpob3ZlciB7XG4gIGJhY2tncm91bmQtY29sb3I6IHJnYmEoMjU1LCAyNTUsIDI1NSwgMC4xKTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWRhbm1ha3Uge1xuICBwYWRkaW5nOiA1cHggMDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWRhbm1ha3UgLmRwbGF5ZXItbGFiZWwge1xuICBwYWRkaW5nOiAwIDEwcHg7XG4gIGRpc3BsYXk6IGlubGluZTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWRhbm1ha3U6aG92ZXIgLmRwbGF5ZXItbGFiZWwge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zZXR0aW5nIC5kcGxheWVyLXNldHRpbmctZGFubWFrdTpob3ZlciAuZHBsYXllci1kYW5tYWt1LWJhci13cmFwIHtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zZXR0aW5nIC5kcGxheWVyLXNldHRpbmctZGFubWFrdS5kcGxheWVyLXNldHRpbmctZGFubWFrdS1hY3RpdmUgLmRwbGF5ZXItbGFiZWwge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1zZXR0aW5nIC5kcGxheWVyLXNldHRpbmctZGFubWFrdS5kcGxheWVyLXNldHRpbmctZGFubWFrdS1hY3RpdmUgLmRwbGF5ZXItZGFubWFrdS1iYXItd3JhcCB7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWRhbm1ha3UgLmRwbGF5ZXItZGFubWFrdS1iYXItd3JhcCB7XG4gIHBhZGRpbmc6IDAgMTBweDtcbiAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgZGlzcGxheTogbm9uZTtcbiAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbiAgaGVpZ2h0OiAxMDAlO1xuICB3aWR0aDogMTAwJTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWRhbm1ha3UgLmRwbGF5ZXItZGFubWFrdS1iYXItd3JhcCAuZHBsYXllci1kYW5tYWt1LWJhciB7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgdG9wOiA4LjVweDtcbiAgd2lkdGg6IDEwMCU7XG4gIGhlaWdodDogM3B4O1xuICBiYWNrZ3JvdW5kOiAjZmZmO1xuICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlLWluLW91dDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWRhbm1ha3UgLmRwbGF5ZXItZGFubWFrdS1iYXItd3JhcCAuZHBsYXllci1kYW5tYWt1LWJhciAuZHBsYXllci1kYW5tYWt1LWJhci1pbm5lciB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgYm90dG9tOiAwO1xuICBsZWZ0OiAwO1xuICBoZWlnaHQ6IDEwMCU7XG4gIHRyYW5zaXRpb246IGFsbCAwLjFzIGVhc2U7XG4gIGJhY2tncm91bmQ6ICNhYWE7XG4gIHdpbGwtY2hhbmdlOiB3aWR0aDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItc2V0dGluZyAuZHBsYXllci1zZXR0aW5nLWRhbm1ha3UgLmRwbGF5ZXItZGFubWFrdS1iYXItd3JhcCAuZHBsYXllci1kYW5tYWt1LWJhciAuZHBsYXllci1kYW5tYWt1LWJhci1pbm5lciAuZHBsYXllci10aHVtYiB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAwO1xuICByaWdodDogNXB4O1xuICBtYXJnaW4tdG9wOiAtNHB4O1xuICBtYXJnaW4tcmlnaHQ6IC0xMHB4O1xuICBoZWlnaHQ6IDExcHg7XG4gIHdpZHRoOiAxMXB4O1xuICBib3JkZXItcmFkaXVzOiA1MCU7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgdHJhbnNpdGlvbjogYWxsIDAuM3MgZWFzZS1pbi1vdXQ7XG4gIGJhY2tncm91bmQ6ICNhYWE7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLWZ1bGwge1xuICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gIGhlaWdodDogMTAwJTtcbiAgcG9zaXRpb246IHJlbGF0aXZlO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1mdWxsOmhvdmVyIC5kcGxheWVyLWZ1bGwtaW4taWNvbiB7XG4gIGRpc3BsYXk6IGJsb2NrO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1mdWxsIC5kcGxheWVyLWZ1bGwtaW4taWNvbiB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAtMzBweDtcbiAgei1pbmRleDogMTtcbiAgZGlzcGxheTogbm9uZTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItcXVhbGl0eSB7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICBoZWlnaHQ6IDEwMCU7XG4gIHotaW5kZXg6IDI7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXF1YWxpdHk6aG92ZXIgLmRwbGF5ZXItcXVhbGl0eS1saXN0IHtcbiAgZGlzcGxheTogYmxvY2s7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXF1YWxpdHk6aG92ZXIgLmRwbGF5ZXItcXVhbGl0eS1tYXNrIHtcbiAgZGlzcGxheTogYmxvY2s7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXF1YWxpdHkgLmRwbGF5ZXItcXVhbGl0eS1tYXNrIHtcbiAgZGlzcGxheTogbm9uZTtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBib3R0b206IDM4cHg7XG4gIGxlZnQ6IC0xOHB4O1xuICB3aWR0aDogODBweDtcbiAgcGFkZGluZy1ib3R0b206IDEycHg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXF1YWxpdHkgLmRwbGF5ZXItcXVhbGl0eS1saXN0IHtcbiAgZGlzcGxheTogbm9uZTtcbiAgZm9udC1zaXplOiAxMnB4O1xuICB3aWR0aDogODBweDtcbiAgYm9yZGVyLXJhZGl1czogMnB4O1xuICBiYWNrZ3JvdW5kOiByZ2JhKDI4LCAyOCwgMjgsIDAuOSk7XG4gIHBhZGRpbmc6IDVweCAwO1xuICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlLWluLW91dDtcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgY29sb3I6ICNmZmY7XG4gIHRleHQtYWxpZ246IGNlbnRlcjtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItcXVhbGl0eSAuZHBsYXllci1xdWFsaXR5LWl0ZW0ge1xuICBoZWlnaHQ6IDI1cHg7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIGN1cnNvcjogcG9pbnRlcjtcbiAgbGluZS1oZWlnaHQ6IDI1cHg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXF1YWxpdHkgLmRwbGF5ZXItcXVhbGl0eS1pdGVtOmhvdmVyIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogcmdiYSgyNTUsIDI1NSwgMjU1LCAwLjEpO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1jb21tZW50IHtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICBoZWlnaHQ6IDEwMCU7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLWxhYmVsIHtcbiAgY29sb3I6ICNlZWU7XG4gIGZvbnQtc2l6ZTogMTNweDtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICB2ZXJ0aWNhbC1hbGlnbjogbWlkZGxlO1xuICB3aGl0ZS1zcGFjZTogbm93cmFwO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci10b2dnbGUge1xuICB3aWR0aDogMzJweDtcbiAgaGVpZ2h0OiAyMHB4O1xuICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gIGZvbnQtc2l6ZTogMDtcbiAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IDVweDtcbiAgcmlnaHQ6IDEwcHg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXRvZ2dsZSBpbnB1dCB7XG4gIG1heC1oZWlnaHQ6IDA7XG4gIG1heC13aWR0aDogMDtcbiAgZGlzcGxheTogbm9uZTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItdG9nZ2xlIGlucHV0ICsgbGFiZWwge1xuICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgYm94LXNoYWRvdzogI2RmZGZkZiAwIDAgMCAwIGluc2V0O1xuICBib3JkZXI6IDFweCBzb2xpZCAjZGZkZmRmO1xuICBoZWlnaHQ6IDIwcHg7XG4gIHdpZHRoOiAzMnB4O1xuICBib3JkZXItcmFkaXVzOiAxMHB4O1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBjdXJzb3I6IHBvaW50ZXI7XG4gIHRyYW5zaXRpb246IDAuMnMgZWFzZS1pbi1vdXQ7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXRvZ2dsZSBpbnB1dCArIGxhYmVsOmJlZm9yZSB7XG4gIGNvbnRlbnQ6IFwiXCI7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgZGlzcGxheTogYmxvY2s7XG4gIGhlaWdodDogMThweDtcbiAgd2lkdGg6IDE4cHg7XG4gIHRvcDogMDtcbiAgbGVmdDogMDtcbiAgYm9yZGVyLXJhZGl1czogMTVweDtcbiAgdHJhbnNpdGlvbjogMC4ycyBlYXNlLWluLW91dDtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItdG9nZ2xlIGlucHV0ICsgbGFiZWw6YWZ0ZXIge1xuICBjb250ZW50OiBcIlwiO1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGRpc3BsYXk6IGJsb2NrO1xuICBsZWZ0OiAwO1xuICB0b3A6IDA7XG4gIGJvcmRlci1yYWRpdXM6IDE1cHg7XG4gIGJhY2tncm91bmQ6ICNmZmY7XG4gIHRyYW5zaXRpb246IDAuMnMgZWFzZS1pbi1vdXQ7XG4gIGJveC1zaGFkb3c6IDAgMXB4IDNweCByZ2JhKDAsIDAsIDAsIDAuNCk7XG4gIGhlaWdodDogMThweDtcbiAgd2lkdGg6IDE4cHg7XG59XG4uZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXRvZ2dsZSBpbnB1dDpjaGVja2VkICsgbGFiZWwge1xuICBib3JkZXItY29sb3I6IHJnYmEoMjU1LCAyNTUsIDI1NSwgMC41KTtcbn1cbi5kcGxheWVyLWNvbnRyb2xsZXIgLmRwbGF5ZXItaWNvbnMgLmRwbGF5ZXItdG9nZ2xlIGlucHV0OmNoZWNrZWQgKyBsYWJlbDpiZWZvcmUge1xuICB3aWR0aDogMzBweDtcbiAgYmFja2dyb3VuZDogcmdiYSgyNTUsIDI1NSwgMjU1LCAwLjUpO1xufVxuLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci10b2dnbGUgaW5wdXQ6Y2hlY2tlZCArIGxhYmVsOmFmdGVyIHtcbiAgbGVmdDogMTJweDtcbn1cbi5kcGxheWVyLW1vYmlsZS1wbGF5IHtcbiAgZGlzcGxheTogbm9uZTtcbiAgd2lkdGg6IDUwcHg7XG4gIGhlaWdodDogNTBweDtcbiAgYm9yZGVyOiBub25lO1xuICBiYWNrZ3JvdW5kLWNvbG9yOiB0cmFuc3BhcmVudDtcbiAgb3V0bGluZTogbm9uZTtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICBib3R0b206IDA7XG4gIG9wYWNpdHk6IDAuODtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBsZWZ0OiA1MCU7XG4gIHRvcDogNTAlO1xuICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgtNTAlLCAtNTAlKTtcbn1cbi5kcGxheWVyLWRhbm1ha3Uge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIGxlZnQ6IDA7XG4gIHJpZ2h0OiAwO1xuICB0b3A6IDA7XG4gIGJvdHRvbTogMDtcbiAgZm9udC1zaXplOiAyMnB4O1xuICBjb2xvcjogI2ZmZjtcbn1cbi5kcGxheWVyLWRhbm1ha3UgLmRwbGF5ZXItZGFubWFrdS1pdGVtIHtcbiAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgdXNlci1zZWxlY3Q6IG5vbmU7XG4gIGN1cnNvcjogZGVmYXVsdDtcbiAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgdGV4dC1zaGFkb3c6IDAuNXB4IDAuNXB4IDAuNXB4IHJnYmEoMCwgMCwgMCwgMC41KTtcbn1cbi5kcGxheWVyLWRhbm1ha3UgLmRwbGF5ZXItZGFubWFrdS1pdGVtLS1kZW1vIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB2aXNpYmlsaXR5OiBoaWRkZW47XG59XG4uZHBsYXllci1kYW5tYWt1IC5kcGxheWVyLWRhbm1ha3UtcmlnaHQge1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHJpZ2h0OiAwO1xuICB0cmFuc2Zvcm06IHRyYW5zbGF0ZVgoMTAwJSk7XG59XG4uZHBsYXllci1kYW5tYWt1IC5kcGxheWVyLWRhbm1ha3UtcmlnaHQuZHBsYXllci1kYW5tYWt1LW1vdmUge1xuICB3aWxsLWNoYW5nZTogdHJhbnNmb3JtO1xuICBhbmltYXRpb24tbmFtZTogJ2Rhbm1ha3UnO1xuICBhbmltYXRpb24tdGltaW5nLWZ1bmN0aW9uOiBsaW5lYXI7XG4gIGFuaW1hdGlvbi1wbGF5LXN0YXRlOiBwYXVzZWQ7XG59XG5Aa2V5ZnJhbWVzIGRhbm1ha3Uge1xuICBmcm9tIHtcbiAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZVgoMTAwJSk7XG4gIH1cbn1cbi5kcGxheWVyLWRhbm1ha3UgLmRwbGF5ZXItZGFubWFrdS10b3AsXG4uZHBsYXllci1kYW5tYWt1IC5kcGxheWVyLWRhbm1ha3UtYm90dG9tIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB3aWR0aDogMTAwJTtcbiAgdGV4dC1hbGlnbjogY2VudGVyO1xuICB2aXNpYmlsaXR5OiBoaWRkZW47XG59XG4uZHBsYXllci1kYW5tYWt1IC5kcGxheWVyLWRhbm1ha3UtdG9wLmRwbGF5ZXItZGFubWFrdS1tb3ZlLFxuLmRwbGF5ZXItZGFubWFrdSAuZHBsYXllci1kYW5tYWt1LWJvdHRvbS5kcGxheWVyLWRhbm1ha3UtbW92ZSB7XG4gIHdpbGwtY2hhbmdlOiB2aXNpYmlsaXR5O1xuICBhbmltYXRpb24tbmFtZTogJ2Rhbm1ha3UtY2VudGVyJztcbiAgYW5pbWF0aW9uLXRpbWluZy1mdW5jdGlvbjogbGluZWFyO1xuICBhbmltYXRpb24tcGxheS1zdGF0ZTogcGF1c2VkO1xufVxuQGtleWZyYW1lcyBkYW5tYWt1LWNlbnRlciB7XG4gIGZyb20ge1xuICAgIHZpc2liaWxpdHk6IHZpc2libGU7XG4gIH1cbiAgdG8ge1xuICAgIHZpc2liaWxpdHk6IHZpc2libGU7XG4gIH1cbn1cbi5kcGxheWVyLWxvZ28ge1xuICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBsZWZ0OiAyMHB4O1xuICB0b3A6IDIwcHg7XG4gIG1heC13aWR0aDogNTBweDtcbiAgbWF4LWhlaWdodDogNTBweDtcbn1cbi5kcGxheWVyLWxvZ28gaW1nIHtcbiAgbWF4LXdpZHRoOiAxMDAlO1xuICBtYXgtaGVpZ2h0OiAxMDAlO1xuICBiYWNrZ3JvdW5kOiBub25lO1xufVxuLmRwbGF5ZXItbWVudSB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgd2lkdGg6IDE3MHB4O1xuICBib3JkZXItcmFkaXVzOiAycHg7XG4gIGJhY2tncm91bmQ6IHJnYmEoMjgsIDI4LCAyOCwgMC44NSk7XG4gIHBhZGRpbmc6IDVweCAwO1xuICBvdmVyZmxvdzogaGlkZGVuO1xuICB6LWluZGV4OiAzO1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItbWVudS5kcGxheWVyLW1lbnUtc2hvdyB7XG4gIGRpc3BsYXk6IGJsb2NrO1xufVxuLmRwbGF5ZXItbWVudSAuZHBsYXllci1tZW51LWl0ZW0ge1xuICBoZWlnaHQ6IDMwcHg7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIGN1cnNvcjogcG9pbnRlcjtcbn1cbi5kcGxheWVyLW1lbnUgLmRwbGF5ZXItbWVudS1pdGVtOmhvdmVyIHtcbiAgYmFja2dyb3VuZC1jb2xvcjogcmdiYSgyNTUsIDI1NSwgMjU1LCAwLjEpO1xufVxuLmRwbGF5ZXItbWVudSAuZHBsYXllci1tZW51LWl0ZW0gYSB7XG4gIHBhZGRpbmc6IDAgMTBweDtcbiAgbGluZS1oZWlnaHQ6IDMwcHg7XG4gIGNvbG9yOiAjZWVlO1xuICBmb250LXNpemU6IDEzcHg7XG4gIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbiAgd2lkdGg6IDEwMCU7XG4gIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICBvdmVyZmxvdzogaGlkZGVuO1xufVxuLmRwbGF5ZXItbWVudSAuZHBsYXllci1tZW51LWl0ZW0gYTpob3ZlciB7XG4gIHRleHQtZGVjb3JhdGlvbjogbm9uZTtcbn1cbi5kcGxheWVyLW5vdGljZS1saXN0IHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBib3R0b206IDYwcHg7XG4gIGxlZnQ6IDIwcHg7XG59XG4uZHBsYXllci1ub3RpY2UtbGlzdCAuZHBsYXllci1ub3RpY2Uge1xuICBib3JkZXItcmFkaXVzOiAycHg7XG4gIGJhY2tncm91bmQ6IHJnYmEoMjgsIDI4LCAyOCwgMC45KTtcbiAgdHJhbnNpdGlvbjogYWxsIDAuM3MgZWFzZS1pbi1vdXQ7XG4gIG92ZXJmbG93OiBoaWRkZW47XG4gIGNvbG9yOiAjZmZmO1xuICBkaXNwbGF5OiB0YWJsZTtcbiAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gIGFuaW1hdGlvbjogc2hvd05vdGljZSAwLjNzIGVhc2UgMSBmb3J3YXJkcztcbn1cbi5kcGxheWVyLW5vdGljZS1saXN0IC5yZW1vdmUtbm90aWNlIHtcbiAgYW5pbWF0aW9uOiByZW1vdmVOb3RpY2UgMC4zcyBlYXNlIDEgZm9yd2FyZHM7XG59XG5Aa2V5ZnJhbWVzIHNob3dOb3RpY2Uge1xuICBmcm9tIHtcbiAgICBwYWRkaW5nOiAwO1xuICAgIGZvbnQtc2l6ZTogMDtcbiAgICBtYXJnaW4tdG9wOiAwO1xuICB9XG4gIHRvIHtcbiAgICBwYWRkaW5nOiA3cHggMjBweDtcbiAgICBmb250LXNpemU6IDE0cHg7XG4gICAgbWFyZ2luLXRvcDogNXB4O1xuICB9XG59XG5Aa2V5ZnJhbWVzIHJlbW92ZU5vdGljZSB7XG4gIDAlIHtcbiAgICBwYWRkaW5nOiA3cHggMjBweDtcbiAgICBmb250LXNpemU6IDE0cHg7XG4gICAgbWFyZ2luLXRvcDogNXB4O1xuICB9XG4gIDIwJSB7XG4gICAgZm9udC1zaXplOiAxMnB4O1xuICB9XG4gIDIxJSB7XG4gICAgZm9udC1zaXplOiAwO1xuICAgIHBhZGRpbmc6IDdweCAxMHB4O1xuICB9XG4gIDEwMCUge1xuICAgIHBhZGRpbmc6IDA7XG4gICAgbWFyZ2luLXRvcDogMDtcbiAgICBmb250LXNpemU6IDA7XG4gIH1cbn1cbi5kcGxheWVyLXN1YnRpdGxlIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICBib3R0b206IDQwcHg7XG4gIHdpZHRoOiA5MCU7XG4gIGxlZnQ6IDUlO1xuICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gIGNvbG9yOiAjZmZmO1xuICB0ZXh0LXNoYWRvdzogMC41cHggMC41cHggMC41cHggcmdiYSgwLCAwLCAwLCAwLjUpO1xuICBmb250LXNpemU6IDIwcHg7XG59XG4uZHBsYXllci1zdWJ0aXRsZS5kcGxheWVyLXN1YnRpdGxlLWhpZGUge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItbWFzayB7XG4gIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgdG9wOiAwO1xuICBib3R0b206IDA7XG4gIGxlZnQ6IDA7XG4gIHJpZ2h0OiAwO1xuICB6LWluZGV4OiAxO1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItbWFzay5kcGxheWVyLW1hc2stc2hvdyB7XG4gIGRpc3BsYXk6IGJsb2NrO1xufVxuLmRwbGF5ZXItdmlkZW8td3JhcCB7XG4gIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgYmFja2dyb3VuZDogIzAwMDtcbiAgZm9udC1zaXplOiAwO1xuICB3aWR0aDogMTAwJTtcbiAgaGVpZ2h0OiAxMDAlO1xufVxuLmRwbGF5ZXItdmlkZW8td3JhcCAuZHBsYXllci12aWRlbyB7XG4gIHdpZHRoOiAxMDAlO1xuICBoZWlnaHQ6IDEwMCU7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uZHBsYXllci12aWRlby13cmFwIC5kcGxheWVyLXZpZGVvLWN1cnJlbnQge1xuICBkaXNwbGF5OiBibG9jaztcbn1cbi5kcGxheWVyLXZpZGVvLXdyYXAgLmRwbGF5ZXItdmlkZW8tcHJlcGFyZSB7XG4gIGRpc3BsYXk6IG5vbmU7XG59XG4uZHBsYXllci1pbmZvLXBhbmVsIHtcbiAgcG9zaXRpb246IGFic29sdXRlO1xuICB0b3A6IDEwcHg7XG4gIGxlZnQ6IDEwcHg7XG4gIHdpZHRoOiA0MDBweDtcbiAgYmFja2dyb3VuZDogcmdiYSgyOCwgMjgsIDI4LCAwLjgpO1xuICBwYWRkaW5nOiAxMHB4O1xuICBjb2xvcjogI2ZmZjtcbiAgZm9udC1zaXplOiAxMnB4O1xuICBib3JkZXItcmFkaXVzOiAycHg7XG59XG4uZHBsYXllci1pbmZvLXBhbmVsLWhpZGUge1xuICBkaXNwbGF5OiBub25lO1xufVxuLmRwbGF5ZXItaW5mby1wYW5lbCAuZHBsYXllci1pbmZvLXBhbmVsLWNsb3NlIHtcbiAgY3Vyc29yOiBwb2ludGVyO1xuICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gIHJpZ2h0OiAxMHB4O1xuICB0b3A6IDEwcHg7XG59XG4uZHBsYXllci1pbmZvLXBhbmVsIC5kcGxheWVyLWluZm8tcGFuZWwtaXRlbSA+IHNwYW4ge1xuICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gIHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG4gIGxpbmUtaGVpZ2h0OiAxNXB4O1xuICB3aGl0ZS1zcGFjZTogbm93cmFwO1xuICB0ZXh0LW92ZXJmbG93OiBlbGxpcHNpcztcbiAgb3ZlcmZsb3c6IGhpZGRlbjtcbn1cbi5kcGxheWVyLWluZm8tcGFuZWwgLmRwbGF5ZXItaW5mby1wYW5lbC1pdGVtLXRpdGxlIHtcbiAgd2lkdGg6IDEwMHB4O1xuICB0ZXh0LWFsaWduOiByaWdodDtcbiAgbWFyZ2luLXJpZ2h0OiAxMHB4O1xufVxuLmRwbGF5ZXItaW5mby1wYW5lbCAuZHBsYXllci1pbmZvLXBhbmVsLWl0ZW0tZGF0YSB7XG4gIHdpZHRoOiAyNjBweDtcbn1cbiIsIi5kcGxheWVyIHtcbiAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gICAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgICB1c2VyLXNlbGVjdDogbm9uZTtcbiAgICBsaW5lLWhlaWdodDogMTtcblxuICAgICoge1xuICAgICAgICBib3gtc2l6aW5nOiBjb250ZW50LWJveDtcbiAgICB9XG5cbiAgICBzdmcge1xuICAgICAgICB3aWR0aDogMTAwJTtcbiAgICAgICAgaGVpZ2h0OiAxMDAlO1xuXG4gICAgICAgIHBhdGgsXG4gICAgICAgIGNpcmNsZSB7XG4gICAgICAgICAgICBmaWxsOiAjZmZmO1xuICAgICAgICB9XG4gICAgfVxuXG4gICAgJjotd2Via2l0LWZ1bGwtc2NyZWVuIHtcbiAgICAgICAgd2lkdGg6IDEwMCU7XG4gICAgICAgIGhlaWdodDogMTAwJTtcbiAgICAgICAgYmFja2dyb3VuZDogIzAwMDtcbiAgICAgICAgcG9zaXRpb246IGZpeGVkO1xuICAgICAgICB6LWluZGV4OiAxMDAwMDA7XG4gICAgICAgIGxlZnQ6IDA7XG4gICAgICAgIHRvcDogMDtcbiAgICAgICAgbWFyZ2luOiAwO1xuICAgICAgICBwYWRkaW5nOiAwO1xuICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZSgwLCAwKTtcbiAgICAgICAgXG4gICAgfVxuXG4gICAgJi5kcGxheWVyLW5vLWRhbm1ha3Uge1xuICAgICAgICAuZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIC5kcGxheWVyLXNldHRpbmcgLmRwbGF5ZXItc2V0dGluZy1ib3gge1xuICAgICAgICAgICAgLmRwbGF5ZXItc2V0dGluZy1zaG93ZGFuLFxuICAgICAgICAgICAgLmRwbGF5ZXItc2V0dGluZy1kYW5tYWt1LFxuICAgICAgICAgICAgLmRwbGF5ZXItc2V0dGluZy1kYW51bmxpbWl0IHtcbiAgICAgICAgICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgICAgICAgICAgfVxuICAgICAgICB9XG5cbiAgICAgICAgLmRwbGF5ZXItY29udHJvbGxlciAuZHBsYXllci1pY29ucyAuZHBsYXllci1jb21tZW50IHtcbiAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgIH1cblxuICAgICAgICAuZHBsYXllci1kYW5tYWt1IHtcbiAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgIH1cbiAgICB9XG5cbiAgICAmLmRwbGF5ZXItbGl2ZSB7XG4gICAgICAgIC5kcGxheWVyLXRpbWUge1xuICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1iYXItd3JhcCB7XG4gICAgICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLXNldHRpbmctc3BlZWQge1xuICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1zZXR0aW5nLWxvb3Age1xuICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgfVxuXG4gICAgICAgICYuZHBsYXllci1uby1kYW5tYWt1IHtcbiAgICAgICAgICAgIC5kcGxheWVyLXNldHRpbmcge1xuICAgICAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICB9XG4gICAgICAgIH1cbiAgICB9XG5cbiAgICAmLmRwbGF5ZXItYXJyb3cge1xuICAgICAgICAuZHBsYXllci1kYW5tYWt1IHtcbiAgICAgICAgICAgIGZvbnQtc2l6ZTogMThweDtcbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1pY29uIHtcbiAgICAgICAgICAgIG1hcmdpbjogMCAtM3B4O1xuICAgICAgICB9XG4gICAgfVxuXG4gICAgJi5kcGxheWVyLXBsYXlpbmcge1xuICAgICAgICAuZHBsYXllci1kYW5tYWt1IC5kcGxheWVyLWRhbm1ha3UtbW92ZSB7XG4gICAgICAgICAgICBhbmltYXRpb24tcGxheS1zdGF0ZTogcnVubmluZztcbiAgICAgICAgfVxuXG4gICAgICAgIEBtZWRpYSAobWluLXdpZHRoOiA5MDBweCkge1xuICAgICAgICAgICAgLmRwbGF5ZXItY29udHJvbGxlci1tYXNrIHtcbiAgICAgICAgICAgICAgICBvcGFjaXR5OiAwO1xuICAgICAgICAgICAgfVxuICAgICAgICAgICAgLmRwbGF5ZXItY29udHJvbGxlciB7XG4gICAgICAgICAgICAgICAgb3BhY2l0eTogMDtcbiAgICAgICAgICAgIH1cblxuICAgICAgICAgICAgJjpob3ZlciB7XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItY29udHJvbGxlci1tYXNrIHtcbiAgICAgICAgICAgICAgICAgICAgb3BhY2l0eTogMTtcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItY29udHJvbGxlciB7XG4gICAgICAgICAgICAgICAgICAgIG9wYWNpdHk6IDE7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgfVxuICAgICAgICB9XG4gICAgfVxuXG4gICAgJi5kcGxheWVyLWxvYWRpbmcge1xuICAgICAgICAuZHBsYXllci1iZXplbCAuZGlwbGF5ZXItbG9hZGluZy1pY29uIHtcbiAgICAgICAgICAgIGRpc3BsYXk6IGJsb2NrO1xuICAgICAgICB9XG4gICAgfVxuXG4gICAgJi5kcGxheWVyLWxvYWRpbmcsXG4gICAgJi5kcGxheWVyLXBhdXNlZCB7XG4gICAgICAgIC5kcGxheWVyLWRhbm1ha3UsXG4gICAgICAgIC5kcGxheWVyLWRhbm1ha3UtbW92ZSB7XG4gICAgICAgICAgICBhbmltYXRpb24tcGxheS1zdGF0ZTogcGF1c2VkO1xuICAgICAgICB9XG4gICAgfVxuXG4gICAgJi5kcGxheWVyLWhpZGUtY29udHJvbGxlciB7XG4gICAgICAgIGN1cnNvcjogbm9uZTtcblxuICAgICAgICAuZHBsYXllci1jb250cm9sbGVyLW1hc2sge1xuICAgICAgICAgICAgb3BhY2l0eTogMDtcbiAgICAgICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlWSgxMDAlKTtcbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1jb250cm9sbGVyIHtcbiAgICAgICAgICAgIG9wYWNpdHk6IDA7XG4gICAgICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZVkoMTAwJSk7XG4gICAgICAgIH1cbiAgICB9XG4gICAgJi5kcGxheWVyLXNob3ctY29udHJvbGxlciB7XG4gICAgICAgIC5kcGxheWVyLWNvbnRyb2xsZXItbWFzayB7XG4gICAgICAgICAgICBvcGFjaXR5OiAxO1xuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLWNvbnRyb2xsZXIge1xuICAgICAgICAgICAgb3BhY2l0eTogMTtcbiAgICAgICAgfVxuICAgIH1cbiAgICAmLmRwbGF5ZXItZnVsbGVkIHtcbiAgICAgICAgcG9zaXRpb246IGZpeGVkO1xuICAgICAgICB6LWluZGV4OiAxMDAwMDA7XG4gICAgICAgIGxlZnQ6IDA7XG4gICAgICAgIHRvcDogMDtcbiAgICAgICAgd2lkdGg6IDEwMCUgIWltcG9ydGFudDtcbiAgICAgICAgaGVpZ2h0OiAxMDAlICFpbXBvcnRhbnQ7XG4gICAgfVxuICAgICYuZHBsYXllci1tb2JpbGUge1xuICAgICAgICAuZHBsYXllci1jb250cm9sbGVyIC5kcGxheWVyLWljb25zIHtcbiAgICAgICAgICAgIC5kcGxheWVyLXZvbHVtZSxcbiAgICAgICAgICAgIC5kcGxheWVyLWNhbWVyYS1pY29uLFxuICAgICAgICAgICAgLmRwbGF5ZXItYWlycGxheS1pY29uLFxuICAgICAgICAgICAgLmRwbGF5ZXItY2hyb21lY2FzdC1pY29uLFxuICAgICAgICAgICAgLmRwbGF5ZXItcGxheS1pY29uIHtcbiAgICAgICAgICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgICAgICAgICAgfVxuICAgICAgICAgICAgLmRwbGF5ZXItZnVsbCAuZHBsYXllci1mdWxsLWluLWljb24ge1xuICAgICAgICAgICAgICAgIHBvc2l0aW9uOiBzdGF0aWM7XG4gICAgICAgICAgICAgICAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICAgICAgICAgICAgfVxuICAgICAgICB9XG5cbiAgICAgICAgLmRwbGF5ZXItYmFyLXRpbWUge1xuICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgfVxuXG4gICAgICAgICYuZHBsYXllci1oaWRlLWNvbnRyb2xsZXIge1xuICAgICAgICAgICAgLmRwbGF5ZXItbW9iaWxlLXBsYXkge1xuICAgICAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICB9XG4gICAgICAgIH1cblxuICAgICAgICAuZHBsYXllci1tb2JpbGUtcGxheSB7XG4gICAgICAgICAgICBkaXNwbGF5OiBibG9jaztcbiAgICAgICAgfVxuICAgIH1cbn1cblxuLy8gVG8gaGlkZSBzY3JvbGwgYmFyLCBhcHBseSB0aGlzIGNsYXNzIHRvIDxib2R5PlxuLmRwbGF5ZXItd2ViLWZ1bGxzY3JlZW4tZml4IHtcbiAgICBwb3NpdGlvbjogZml4ZWQ7XG4gICAgdG9wOiAwO1xuICAgIGxlZnQ6IDA7XG4gICAgbWFyZ2luOiAwO1xuICAgIHBhZGRpbmc6IDA7XG59XG4iLCJAaW1wb3J0ICcuLi8uLi9ub2RlX21vZHVsZXMvYmFsbG9vbi1jc3MvYmFsbG9vbi5jc3MnO1xuXG5bZGF0YS1iYWxsb29uXTpiZWZvcmUge1xuICAgIGRpc3BsYXk6IG5vbmU7XG59XG5cbltkYXRhLWJhbGxvb25dOmFmdGVyIHtcbiAgICBwYWRkaW5nOiAwLjNlbSAwLjdlbTtcbiAgICBiYWNrZ3JvdW5kOiByZ2JhKDE3LCAxNywgMTcsIDAuNyk7XG59XG5cbltkYXRhLWJhbGxvb25dW2RhdGEtYmFsbG9vbi1wb3M9XCJ1cFwiXTphZnRlciB7XG4gICAgbWFyZ2luLWJvdHRvbTogMDtcbn0iLCIuZHBsYXllci1iZXplbCB7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIGxlZnQ6IDA7XG4gICAgcmlnaHQ6IDA7XG4gICAgdG9wOiAwO1xuICAgIGJvdHRvbTogMDtcbiAgICBmb250LXNpemU6IDIycHg7XG4gICAgY29sb3I6ICNmZmY7XG4gICAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gICAgLmRwbGF5ZXItYmV6ZWwtaWNvbiB7XG4gICAgICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICAgICAgdG9wOiA1MCU7XG4gICAgICAgIGxlZnQ6IDUwJTtcbiAgICAgICAgbWFyZ2luOiAtMjZweCAwIDAgLTI2cHg7XG4gICAgICAgIGhlaWdodDogNTJweDtcbiAgICAgICAgd2lkdGg6IDUycHg7XG4gICAgICAgIHBhZGRpbmc6IDEycHg7XG4gICAgICAgIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gICAgICAgIGJhY2tncm91bmQ6IHJnYmEoMCwgMCwgMCwgLjUpO1xuICAgICAgICBib3JkZXItcmFkaXVzOiA1MCU7XG4gICAgICAgIG9wYWNpdHk6IDA7XG4gICAgICAgIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICAgICAgICAmLmRwbGF5ZXItYmV6ZWwtdHJhbnNpdGlvbiB7XG4gICAgICAgICAgICBhbmltYXRpb246IGJlemVsLWhpZGUgLjVzIGxpbmVhcjtcbiAgICAgICAgfVxuICAgICAgICBAa2V5ZnJhbWVzIGJlemVsLWhpZGUge1xuICAgICAgICAgICAgZnJvbSB7XG4gICAgICAgICAgICAgICAgb3BhY2l0eTogMTtcbiAgICAgICAgICAgICAgICB0cmFuc2Zvcm06IHNjYWxlKDEpO1xuICAgICAgICAgICAgfVxuICAgICAgICAgICAgdG8ge1xuICAgICAgICAgICAgICAgIG9wYWNpdHk6IDA7XG4gICAgICAgICAgICAgICAgdHJhbnNmb3JtOiBzY2FsZSgyKTtcbiAgICAgICAgICAgIH1cbiAgICAgICAgfVxuICAgIH1cbiAgICAuZHBsYXllci1kYW5sb2FkaW5nIHtcbiAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICB0b3A6IDUwJTtcbiAgICAgICAgbWFyZ2luLXRvcDogLTdweDtcbiAgICAgICAgd2lkdGg6IDEwMCU7XG4gICAgICAgIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgICAgICAgZm9udC1zaXplOiAxNHB4O1xuICAgICAgICBsaW5lLWhlaWdodDogMTRweDtcbiAgICAgICAgYW5pbWF0aW9uOiBteS1mYWNlIDVzIGluZmluaXRlIGVhc2UtaW4tb3V0O1xuICAgIH1cbiAgICAuZGlwbGF5ZXItbG9hZGluZy1pY29uIHtcbiAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICB0b3A6IDUwJTtcbiAgICAgICAgbGVmdDogNTAlO1xuICAgICAgICBtYXJnaW46IC0xOHB4IDAgMCAtMThweDtcbiAgICAgICAgaGVpZ2h0OiAzNnB4O1xuICAgICAgICB3aWR0aDogMzZweDtcbiAgICAgICAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gICAgICAgIC5kaXBsYXllci1sb2FkaW5nLWhpZGUge1xuICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgfVxuICAgICAgICAuZGlwbGF5ZXItbG9hZGluZy1kb3Qge1xuICAgICAgICAgICAgYW5pbWF0aW9uOiBkaXBsYXllci1sb2FkaW5nLWRvdC1mYWRlIC44cyBlYXNlIGluZmluaXRlO1xuICAgICAgICAgICAgb3BhY2l0eTogMDtcbiAgICAgICAgICAgIHRyYW5zZm9ybS1vcmlnaW46IDRweCA0cHg7XG4gICAgICAgICAgICBlYWNoKHJhbmdlKDcpLCB7XG4gICAgICAgICAgICAgICAgJi5kaXBsYXllci1sb2FkaW5nLWRvdC1Ae3ZhbHVlfSB7XG4gICAgICAgICAgICAgICAgICAgIGFuaW1hdGlvbi1kZWxheTogKEB2YWx1ZSAqIDAuMXMpO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH0pO1xuICAgICAgICB9XG4gICAgICAgIEBrZXlmcmFtZXMgZGlwbGF5ZXItbG9hZGluZy1kb3QtZmFkZSB7XG4gICAgICAgICAgICAwJSB7XG4gICAgICAgICAgICAgICAgb3BhY2l0eTogLjc7XG4gICAgICAgICAgICAgICAgdHJhbnNmb3JtOiBzY2FsZSgxLjIsIDEuMilcbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIDUwJSB7XG4gICAgICAgICAgICAgICAgb3BhY2l0eTogLjI1O1xuICAgICAgICAgICAgICAgIHRyYW5zZm9ybTogc2NhbGUoLjksIC45KVxuICAgICAgICAgICAgfVxuICAgICAgICAgICAgdG8ge1xuICAgICAgICAgICAgICAgIG9wYWNpdHk6IC4yNTtcbiAgICAgICAgICAgICAgICB0cmFuc2Zvcm06IHNjYWxlKC44NSwgLjg1KVxuICAgICAgICAgICAgfVxuICAgICAgICB9XG4gICAgfVxufSIsIi5kcGxheWVyLW1hc2sge1xuICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICB0b3A6IDA7XG4gICAgYm90dG9tOiAwO1xuICAgIGxlZnQ6IDA7XG4gICAgcmlnaHQ6IDA7XG4gICAgei1pbmRleDogMTtcbiAgICBkaXNwbGF5OiBub25lO1xuICAgICYuZHBsYXllci1tYXNrLXNob3cge1xuICAgICAgICBkaXNwbGF5OiBibG9jaztcbiAgICB9XG59XG5cbi5kcGxheWVyLXZpZGVvLXdyYXAge1xuICAgIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgICBiYWNrZ3JvdW5kOiAjMDAwO1xuICAgIGZvbnQtc2l6ZTogMDtcbiAgICB3aWR0aDogMTAwJTtcbiAgICBoZWlnaHQ6IDEwMCU7XG4gICAgLmRwbGF5ZXItdmlkZW8ge1xuICAgICAgICB3aWR0aDogMTAwJTtcbiAgICAgICAgaGVpZ2h0OiAxMDAlO1xuICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgIH1cbiAgICAuZHBsYXllci12aWRlby1jdXJyZW50IHtcbiAgICAgICAgZGlzcGxheTogYmxvY2s7XG4gICAgfVxuICAgIC5kcGxheWVyLXZpZGVvLXByZXBhcmUge1xuICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgIH1cbn0iLCIuZHBsYXllci1jb250cm9sbGVyLW1hc2sge1xuICAgIGJhY2tncm91bmQ6IHVybChkYXRhOmltYWdlL3BuZztiYXNlNjQsaVZCT1J3MEtHZ29BQUFBTlNVaEVVZ0FBQUFFQUFBREdDQVlBQUFBVCtPcUZBQUFBZGtsRVFWUW96NDJRUVE3QUlBZ0VGL1QvRCtrYnEvUldBbG5ReXlhekE0YW9BQjRGc0JTQS9iRmp1RjFFT0w3VmJySXJCdXVzbXJ0NFpaT1JmYjZlaGJXZG5SSEVJaUlUYUVVS2E1RUpxVWFrUlNhRVlCSlNDWTJkRXN0UVk3QXV4YWh3WEZydlptV2wycmg0SlowN3o5ZEx0ZXNmTmo1cTBGVTNBNU9iYndBQUFBQkpSVTVFcmtKZ2dnPT0pIHJlcGVhdC14IGJvdHRvbTtcbiAgICBoZWlnaHQ6IDk4cHg7XG4gICAgd2lkdGg6IDEwMCU7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIGJvdHRvbTogMDtcbiAgICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlO1xufVxuXG4uZHBsYXllci1jb250cm9sbGVyIHtcbiAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgYm90dG9tOiAwO1xuICAgIGxlZnQ6IDA7XG4gICAgcmlnaHQ6IDA7XG4gICAgaGVpZ2h0OiA0MXB4O1xuICAgIHBhZGRpbmc6IDAgMjBweDtcbiAgICB1c2VyLXNlbGVjdDogbm9uZTtcbiAgICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlO1xuICAgICYuZHBsYXllci1jb250cm9sbGVyLWNvbW1lbnQge1xuICAgICAgICAuZHBsYXllci1pY29ucyB7XG4gICAgICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLWljb25zLmRwbGF5ZXItY29tbWVudC1ib3gge1xuICAgICAgICAgICAgZGlzcGxheTogYmxvY2s7XG4gICAgICAgIH1cbiAgICB9XG4gICAgLmRwbGF5ZXItYmFyLXdyYXAge1xuICAgICAgICBwYWRkaW5nOiA1cHggMDtcbiAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgIGJvdHRvbTogMzNweDtcbiAgICAgICAgd2lkdGg6IGNhbGMoMTAwJSAtIDQwcHgpO1xuICAgICAgICBoZWlnaHQ6IDNweDtcbiAgICAgICAgJjpob3ZlciB7XG4gICAgICAgICAgICAuZHBsYXllci1iYXIgLmRwbGF5ZXItcGxheWVkIC5kcGxheWVyLXRodW1iIHtcbiAgICAgICAgICAgICAgICB0cmFuc2Zvcm06IHNjYWxlKDEpO1xuICAgICAgICAgICAgfVxuICAgICAgICAgICAgLmRwbGF5ZXItaGlnaGxpZ2h0IHtcbiAgICAgICAgICAgICAgICBkaXNwbGF5OiBibG9jaztcbiAgICAgICAgICAgICAgICB3aWR0aDogOHB4O1xuICAgICAgICAgICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlWCgtNHB4KTtcbiAgICAgICAgICAgICAgICB0b3A6IDRweDtcbiAgICAgICAgICAgICAgICBoZWlnaHQ6IDQwJTtcbiAgICAgICAgICAgIH1cbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1oaWdobGlnaHQge1xuICAgICAgICAgICAgei1pbmRleDogMTI7XG4gICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICB0b3A6IDVweDtcbiAgICAgICAgICAgIHdpZHRoOiA2cHg7XG4gICAgICAgICAgICBoZWlnaHQ6IDIwJTtcbiAgICAgICAgICAgIGJvcmRlci1yYWRpdXM6IDZweDtcbiAgICAgICAgICAgIGJhY2tncm91bmQtY29sb3I6ICNmZmY7XG4gICAgICAgICAgICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gICAgICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZVgoLTNweCk7XG4gICAgICAgICAgICB0cmFuc2l0aW9uOiBhbGwgLjJzIGVhc2UtaW4tb3V0O1xuICAgICAgICAgICAgJjpob3ZlciB7XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItaGlnaGxpZ2h0LXRleHQge1xuICAgICAgICAgICAgICAgICAgICBkaXNwbGF5OiBibG9jaztcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgJn4uZHBsYXllci1iYXItcHJldmlldyB7XG4gICAgICAgICAgICAgICAgICAgIG9wYWNpdHk6IDA7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgICZ+LmRwbGF5ZXItYmFyLXRpbWUge1xuICAgICAgICAgICAgICAgICAgICBvcGFjaXR5OiAwO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIC5kcGxheWVyLWhpZ2hsaWdodC10ZXh0IHtcbiAgICAgICAgICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgICAgICAgICAgICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICAgICAgICAgICAgICBsZWZ0OiA1MCU7XG4gICAgICAgICAgICAgICAgdG9wOiAtMjRweDtcbiAgICAgICAgICAgICAgICBwYWRkaW5nOiA1cHggOHB4O1xuICAgICAgICAgICAgICAgIGJhY2tncm91bmQtY29sb3I6IHJnYmEoMCwgMCwgMCwgLjYyKTtcbiAgICAgICAgICAgICAgICBjb2xvcjogI2ZmZjtcbiAgICAgICAgICAgICAgICBib3JkZXItcmFkaXVzOiA0cHg7XG4gICAgICAgICAgICAgICAgZm9udC1zaXplOiAxMnB4O1xuICAgICAgICAgICAgICAgIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gICAgICAgICAgICAgICAgdHJhbnNmb3JtOiB0cmFuc2xhdGVYKC01MCUpO1xuICAgICAgICAgICAgfVxuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLWJhci1wcmV2aWV3IHtcbiAgICAgICAgICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICAgICAgICAgIGJhY2tncm91bmQ6ICNmZmY7XG4gICAgICAgICAgICBwb2ludGVyLWV2ZW50czogbm9uZTtcbiAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICBiYWNrZ3JvdW5kLXNpemU6IDE2MDAwcHggMTAwJTtcbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1iYXItcHJldmlldy1jYW52YXMge1xuICAgICAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICAgICAgd2lkdGg6IDEwMCU7XG4gICAgICAgICAgICBoZWlnaHQ6IDEwMCU7XG4gICAgICAgICAgICB6LWluZGV4OiAxO1xuICAgICAgICAgICAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gICAgICAgIH1cbiAgICAgICAgLmRwbGF5ZXItYmFyLXRpbWUge1xuICAgICAgICAgICAgJi5oaWRkZW4ge1xuICAgICAgICAgICAgICAgIG9wYWNpdHk6IDA7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICBsZWZ0OiAwcHg7XG4gICAgICAgICAgICB0b3A6IC0yMHB4O1xuICAgICAgICAgICAgYm9yZGVyLXJhZGl1czogNHB4O1xuICAgICAgICAgICAgcGFkZGluZzogNXB4IDdweDtcbiAgICAgICAgICAgIGJhY2tncm91bmQtY29sb3I6IHJnYmEoMCwgMCwgMCwgMC42Mik7XG4gICAgICAgICAgICBjb2xvcjogI2ZmZjtcbiAgICAgICAgICAgIGZvbnQtc2l6ZTogMTJweDtcbiAgICAgICAgICAgIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgICAgICAgICAgIG9wYWNpdHk6IDE7XG4gICAgICAgICAgICB0cmFuc2l0aW9uOiBvcGFjaXR5IC4xcyBlYXNlLWluLW91dDtcbiAgICAgICAgICAgIHdvcmQtd3JhcDogbm9ybWFsO1xuICAgICAgICAgICAgd29yZC1icmVhazogbm9ybWFsO1xuICAgICAgICAgICAgei1pbmRleDogMjtcbiAgICAgICAgICAgIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLWJhciB7XG4gICAgICAgICAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gICAgICAgICAgICBoZWlnaHQ6IDNweDtcbiAgICAgICAgICAgIHdpZHRoOiAxMDAlO1xuICAgICAgICAgICAgYmFja2dyb3VuZDogcmdiYSgyNTUsIDI1NSwgMjU1LCAuMik7XG4gICAgICAgICAgICBjdXJzb3I6IHBvaW50ZXI7XG4gICAgICAgICAgICAuZHBsYXllci1sb2FkZWQge1xuICAgICAgICAgICAgICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICAgICAgICAgICAgICBsZWZ0OiAwO1xuICAgICAgICAgICAgICAgIHRvcDogMDtcbiAgICAgICAgICAgICAgICBib3R0b206IDA7XG4gICAgICAgICAgICAgICAgYmFja2dyb3VuZDogcmdiYSgyNTUsIDI1NSwgMjU1LCAuNCk7XG4gICAgICAgICAgICAgICAgaGVpZ2h0OiAzcHg7XG4gICAgICAgICAgICAgICAgdHJhbnNpdGlvbjogYWxsIDAuNXMgZWFzZTtcbiAgICAgICAgICAgICAgICB3aWxsLWNoYW5nZTogd2lkdGg7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAuZHBsYXllci1wbGF5ZWQge1xuICAgICAgICAgICAgICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICAgICAgICAgICAgICBsZWZ0OiAwO1xuICAgICAgICAgICAgICAgIHRvcDogMDtcbiAgICAgICAgICAgICAgICBib3R0b206IDA7XG4gICAgICAgICAgICAgICAgaGVpZ2h0OiAzcHg7XG4gICAgICAgICAgICAgICAgd2lsbC1jaGFuZ2U6IHdpZHRoO1xuICAgICAgICAgICAgICAgIC5kcGxheWVyLXRodW1iIHtcbiAgICAgICAgICAgICAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICAgICAgICAgICAgICB0b3A6IDA7XG4gICAgICAgICAgICAgICAgICAgIHJpZ2h0OiA1cHg7XG4gICAgICAgICAgICAgICAgICAgIG1hcmdpbi10b3A6IC00cHg7XG4gICAgICAgICAgICAgICAgICAgIG1hcmdpbi1yaWdodDogLTEwcHg7XG4gICAgICAgICAgICAgICAgICAgIGhlaWdodDogMTFweDtcbiAgICAgICAgICAgICAgICAgICAgd2lkdGg6IDExcHg7XG4gICAgICAgICAgICAgICAgICAgIGJvcmRlci1yYWRpdXM6IDUwJTtcbiAgICAgICAgICAgICAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICAgICAgICAgICAgICB0cmFuc2l0aW9uOiBhbGwgLjNzIGVhc2UtaW4tb3V0O1xuICAgICAgICAgICAgICAgICAgICB0cmFuc2Zvcm06IHNjYWxlKDApO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgfVxuICAgIH1cbiAgICAuZHBsYXllci1pY29ucyB7XG4gICAgICAgIGhlaWdodDogMzhweDtcbiAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICBib3R0b206IDA7XG4gICAgICAgICYuZHBsYXllci1jb21tZW50LWJveCB7XG4gICAgICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgICAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICAgICAgdHJhbnNpdGlvbjogYWxsIC4zcyBlYXNlLWluLW91dDtcbiAgICAgICAgICAgIHotaW5kZXg6IDI7XG4gICAgICAgICAgICBoZWlnaHQ6IDM4cHg7XG4gICAgICAgICAgICBib3R0b206IDA7XG4gICAgICAgICAgICBsZWZ0OiAyMHB4O1xuICAgICAgICAgICAgcmlnaHQ6IDIwcHg7XG4gICAgICAgICAgICBjb2xvcjogI2ZmZjtcbiAgICAgICAgICAgIC5kcGxheWVyLWljb24ge1xuICAgICAgICAgICAgICAgIHBhZGRpbmc6IDdweDtcbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy1pY29uIHtcbiAgICAgICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICAgICAgbGVmdDogMDtcbiAgICAgICAgICAgICAgICB0b3A6IDA7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAuZHBsYXllci1zZW5kLWljb24ge1xuICAgICAgICAgICAgICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICAgICAgICAgICAgICByaWdodDogMDtcbiAgICAgICAgICAgICAgICB0b3A6IDA7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAuZHBsYXllci1jb21tZW50LXNldHRpbmctYm94IHtcbiAgICAgICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICAgICAgYmFja2dyb3VuZDogcmdiYSgyOCwgMjgsIDI4LCAwLjkpO1xuICAgICAgICAgICAgICAgIGJvdHRvbTogNDFweDtcbiAgICAgICAgICAgICAgICBsZWZ0OiAwO1xuICAgICAgICAgICAgICAgIGJveC1zaGFkb3c6IDAgMCAyNXB4IHJnYmEoMCwgMCwgMCwgLjMpO1xuICAgICAgICAgICAgICAgIGJvcmRlci1yYWRpdXM6IDRweDtcbiAgICAgICAgICAgICAgICBwYWRkaW5nOiAxMHB4IDEwcHggMTZweDtcbiAgICAgICAgICAgICAgICBmb250LXNpemU6IDE0cHg7XG4gICAgICAgICAgICAgICAgd2lkdGg6IDIwNHB4O1xuICAgICAgICAgICAgICAgIHRyYW5zaXRpb246IGFsbCAuM3MgZWFzZS1pbi1vdXQ7XG4gICAgICAgICAgICAgICAgdHJhbnNmb3JtOiBzY2FsZSgwKTtcbiAgICAgICAgICAgICAgICAmLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLW9wZW4ge1xuICAgICAgICAgICAgICAgICAgICB0cmFuc2Zvcm06IHNjYWxlKDEpO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICBpbnB1dFt0eXBlPXJhZGlvXSB7XG4gICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgIGxhYmVsIHtcbiAgICAgICAgICAgICAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAuZHBsYXllci1jb21tZW50LXNldHRpbmctdGl0bGUge1xuICAgICAgICAgICAgICAgICAgICBmb250LXNpemU6IDEzcHg7XG4gICAgICAgICAgICAgICAgICAgIGNvbG9yOiAjZmZmO1xuICAgICAgICAgICAgICAgICAgICBsaW5lLWhlaWdodDogMzBweDtcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLXR5cGUge1xuICAgICAgICAgICAgICAgICAgICBmb250LXNpemU6IDA7XG4gICAgICAgICAgICAgICAgICAgIC5kcGxheWVyLWNvbW1lbnQtc2V0dGluZy10aXRsZSB7XG4gICAgICAgICAgICAgICAgICAgICAgICBtYXJnaW4tYm90dG9tOiA2cHg7XG4gICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgbGFiZWwge1xuICAgICAgICAgICAgICAgICAgICAgICAgJjpudGgtY2hpbGQoMikge1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIHNwYW4ge1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICBib3JkZXItcmFkaXVzOiA0cHggMCAwIDRweDtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgICAgICAgICAmOm50aC1jaGlsZCg0KSB7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgc3BhbiB7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIGJvcmRlci1yYWRpdXM6IDAgNHB4IDRweCAwO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgICAgICBzcGFuIHtcbiAgICAgICAgICAgICAgICAgICAgICAgIHdpZHRoOiAzMyU7XG4gICAgICAgICAgICAgICAgICAgICAgICBwYWRkaW5nOiA0cHggNnB4O1xuICAgICAgICAgICAgICAgICAgICAgICAgbGluZS1oZWlnaHQ6IDE2cHg7XG4gICAgICAgICAgICAgICAgICAgICAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgICAgICAgICAgICAgICAgICAgICBmb250LXNpemU6IDEycHg7XG4gICAgICAgICAgICAgICAgICAgICAgICBjb2xvcjogI2ZmZjtcbiAgICAgICAgICAgICAgICAgICAgICAgIGJvcmRlcjogMXB4IHNvbGlkICNmZmY7XG4gICAgICAgICAgICAgICAgICAgICAgICBtYXJnaW4tcmlnaHQ6IC0xcHg7XG4gICAgICAgICAgICAgICAgICAgICAgICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICAgICAgICAgICAgICAgICAgICAgICAgdGV4dC1hbGlnbjogY2VudGVyO1xuICAgICAgICAgICAgICAgICAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgICAgIGlucHV0OmNoZWNrZWQrc3BhbiB7XG4gICAgICAgICAgICAgICAgICAgICAgICBiYWNrZ3JvdW5kOiAjRTRFNEU2O1xuICAgICAgICAgICAgICAgICAgICAgICAgY29sb3I6ICMxYzFjMWM7XG4gICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItY29tbWVudC1zZXR0aW5nLWNvbG9yIHtcbiAgICAgICAgICAgICAgICAgICAgZm9udC1zaXplOiAwO1xuICAgICAgICAgICAgICAgICAgICBsYWJlbCB7XG4gICAgICAgICAgICAgICAgICAgICAgICBmb250LXNpemU6IDA7XG4gICAgICAgICAgICAgICAgICAgICAgICBwYWRkaW5nOiA2cHg7XG4gICAgICAgICAgICAgICAgICAgICAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgc3BhbiB7XG4gICAgICAgICAgICAgICAgICAgICAgICB3aWR0aDogMjJweDtcbiAgICAgICAgICAgICAgICAgICAgICAgIGhlaWdodDogMjJweDtcbiAgICAgICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgICAgICAgICAgICAgICAgICAgICAgIGJvcmRlci1yYWRpdXM6IDUwJTtcbiAgICAgICAgICAgICAgICAgICAgICAgIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gICAgICAgICAgICAgICAgICAgICAgICBjdXJzb3I6IHBvaW50ZXI7XG4gICAgICAgICAgICAgICAgICAgICAgICAmOmhvdmVyIHtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICBhbmltYXRpb246IG15LWZhY2UgNXMgaW5maW5pdGUgZWFzZS1pbi1vdXQ7XG4gICAgICAgICAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAuZHBsYXllci1jb21tZW50LWlucHV0IHtcbiAgICAgICAgICAgICAgICBvdXRsaW5lOiBub25lO1xuICAgICAgICAgICAgICAgIGJvcmRlcjogbm9uZTtcbiAgICAgICAgICAgICAgICBwYWRkaW5nOiA4cHggMzFweDtcbiAgICAgICAgICAgICAgICBmb250LXNpemU6IDE0cHg7XG4gICAgICAgICAgICAgICAgbGluZS1oZWlnaHQ6IDE4cHg7XG4gICAgICAgICAgICAgICAgdGV4dC1hbGlnbjogY2VudGVyO1xuICAgICAgICAgICAgICAgIGJvcmRlci1yYWRpdXM6IDRweDtcbiAgICAgICAgICAgICAgICBiYWNrZ3JvdW5kOiBub25lO1xuICAgICAgICAgICAgICAgIG1hcmdpbjogMDtcbiAgICAgICAgICAgICAgICBoZWlnaHQ6IDEwMCU7XG4gICAgICAgICAgICAgICAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgICAgICAgICAgICAgICB3aWR0aDogMTAwJTtcbiAgICAgICAgICAgICAgICBjb2xvcjogI2ZmZjtcbiAgICAgICAgICAgICAgICAmOjpwbGFjZWhvbGRlciB7XG4gICAgICAgICAgICAgICAgICAgIGNvbG9yOiAjZmZmO1xuICAgICAgICAgICAgICAgICAgICBvcGFjaXR5OiAwLjg7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgICY6Oi1tcy1jbGVhciB7XG4gICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgfVxuICAgICAgICB9XG4gICAgICAgICYuZHBsYXllci1pY29ucy1sZWZ0IHtcbiAgICAgICAgICAgIC5kcGxheWVyLWljb24ge1xuICAgICAgICAgICAgICAgIHBhZGRpbmc6IDdweDtcbiAgICAgICAgICAgIH1cbiAgICAgICAgfVxuICAgICAgICAmLmRwbGF5ZXItaWNvbnMtcmlnaHQge1xuICAgICAgICAgICAgcmlnaHQ6IDIwcHg7XG4gICAgICAgICAgICAuZHBsYXllci1pY29uIHtcbiAgICAgICAgICAgICAgICBwYWRkaW5nOiA4cHg7XG4gICAgICAgICAgICB9XG4gICAgICAgIH1cbiAgICAgICAgLmRwbGF5ZXItdGltZSxcbiAgICAgICAgLmRwbGF5ZXItbGl2ZS1iYWRnZSB7XG4gICAgICAgICAgICBsaW5lLWhlaWdodDogMzhweDtcbiAgICAgICAgICAgIGNvbG9yOiAjZWVlO1xuICAgICAgICAgICAgdGV4dC1zaGFkb3c6IDAgMCAycHggcmdiYSgwLCAwLCAwLCAuNSk7XG4gICAgICAgICAgICB2ZXJ0aWNhbC1hbGlnbjogbWlkZGxlO1xuICAgICAgICAgICAgZm9udC1zaXplOiAxM3B4O1xuICAgICAgICAgICAgY3Vyc29yOiBkZWZhdWx0O1xuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLWxpdmUtZG90IHtcbiAgICAgICAgICAgIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgICAgICAgICAgIHdpZHRoOiA2cHg7XG4gICAgICAgICAgICBoZWlnaHQ6IDZweDtcbiAgICAgICAgICAgIHZlcnRpY2FsLWFsaWduOiA0JTtcbiAgICAgICAgICAgIG1hcmdpbi1yaWdodDogNXB4O1xuICAgICAgICAgICAgY29udGVudDogJyc7XG4gICAgICAgICAgICBib3JkZXItcmFkaXVzOiA2cHg7XG4gICAgICAgIH1cbiAgICAgICAgLmRwbGF5ZXItaWNvbiB7XG4gICAgICAgICAgICB3aWR0aDogNDBweDtcbiAgICAgICAgICAgIGhlaWdodDogMTAwJTtcbiAgICAgICAgICAgIGJvcmRlcjogbm9uZTtcbiAgICAgICAgICAgIGJhY2tncm91bmQtY29sb3I6IHRyYW5zcGFyZW50O1xuICAgICAgICAgICAgb3V0bGluZTogbm9uZTtcbiAgICAgICAgICAgIGN1cnNvcjogcG9pbnRlcjtcbiAgICAgICAgICAgIHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG4gICAgICAgICAgICBib3gtc2l6aW5nOiBib3JkZXItYm94O1xuICAgICAgICAgICAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICAgICAgICAgICAgLmRwbGF5ZXItaWNvbi1jb250ZW50IHtcbiAgICAgICAgICAgICAgICB0cmFuc2l0aW9uOiBhbGwgLjJzIGVhc2UtaW4tb3V0O1xuICAgICAgICAgICAgICAgIG9wYWNpdHk6IC44O1xuICAgICAgICAgICAgfVxuICAgICAgICAgICAgJjpob3ZlciB7XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItaWNvbi1jb250ZW50IHtcbiAgICAgICAgICAgICAgICAgICAgb3BhY2l0eTogMTtcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAmLmRwbGF5ZXItcXVhbGl0eS1pY29uIHtcbiAgICAgICAgICAgICAgICBjb2xvcjogI2ZmZjtcbiAgICAgICAgICAgICAgICB3aWR0aDogYXV0bztcbiAgICAgICAgICAgICAgICBsaW5lLWhlaWdodDogMjJweDtcbiAgICAgICAgICAgICAgICBmb250LXNpemU6IDE0cHg7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAmLmRwbGF5ZXItY29tbWVudC1pY29uIHtcbiAgICAgICAgICAgICAgICBwYWRkaW5nOiAxMHB4IDlweCA5cHg7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAmLmRwbGF5ZXItc2V0dGluZy1pY29uIHtcbiAgICAgICAgICAgICAgICBwYWRkaW5nLXRvcDogOC41cHg7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAmLmRwbGF5ZXItdm9sdW1lLWljb24ge1xuICAgICAgICAgICAgICAgIHdpZHRoOiA0M3B4O1xuICAgICAgICAgICAgfVxuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLXZvbHVtZSB7XG4gICAgICAgICAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gICAgICAgICAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgICAgICAgICBjdXJzb3I6IHBvaW50ZXI7XG4gICAgICAgICAgICBoZWlnaHQ6IDEwMCU7XG4gICAgICAgICAgICAmOmhvdmVyIHtcbiAgICAgICAgICAgICAgICAuZHBsYXllci12b2x1bWUtYmFyLXdyYXAgLmRwbGF5ZXItdm9sdW1lLWJhciB7XG4gICAgICAgICAgICAgICAgICAgIHdpZHRoOiA0NXB4O1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAuZHBsYXllci12b2x1bWUtYmFyLXdyYXAgLmRwbGF5ZXItdm9sdW1lLWJhciAuZHBsYXllci12b2x1bWUtYmFyLWlubmVyIC5kcGxheWVyLXRodW1iIHtcbiAgICAgICAgICAgICAgICAgICAgdHJhbnNmb3JtOiBzY2FsZSgxKTtcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAmLmRwbGF5ZXItdm9sdW1lLWFjdGl2ZSB7XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItdm9sdW1lLWJhci13cmFwIC5kcGxheWVyLXZvbHVtZS1iYXIge1xuICAgICAgICAgICAgICAgICAgICB3aWR0aDogNDVweDtcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItdm9sdW1lLWJhci13cmFwIC5kcGxheWVyLXZvbHVtZS1iYXIgLmRwbGF5ZXItdm9sdW1lLWJhci1pbm5lciAuZHBsYXllci10aHVtYiB7XG4gICAgICAgICAgICAgICAgICAgIHRyYW5zZm9ybTogc2NhbGUoMSk7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgfVxuICAgICAgICAgICAgLmRwbGF5ZXItdm9sdW1lLWJhci13cmFwIHtcbiAgICAgICAgICAgICAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgICAgICAgICAgICAgbWFyZ2luOiAwIDEwcHggMCAtNXB4O1xuICAgICAgICAgICAgICAgIHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG4gICAgICAgICAgICAgICAgaGVpZ2h0OiAxMDAlO1xuICAgICAgICAgICAgICAgIC5kcGxheWVyLXZvbHVtZS1iYXIge1xuICAgICAgICAgICAgICAgICAgICBwb3NpdGlvbjogcmVsYXRpdmU7XG4gICAgICAgICAgICAgICAgICAgIHRvcDogMTdweDtcbiAgICAgICAgICAgICAgICAgICAgd2lkdGg6IDA7XG4gICAgICAgICAgICAgICAgICAgIGhlaWdodDogM3B4O1xuICAgICAgICAgICAgICAgICAgICBiYWNrZ3JvdW5kOiAjYWFhO1xuICAgICAgICAgICAgICAgICAgICB0cmFuc2l0aW9uOiBhbGwgMC4zcyBlYXNlLWluLW91dDtcbiAgICAgICAgICAgICAgICAgICAgLmRwbGF5ZXItdm9sdW1lLWJhci1pbm5lciB7XG4gICAgICAgICAgICAgICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICAgICAgICAgICAgICBib3R0b206IDA7XG4gICAgICAgICAgICAgICAgICAgICAgICBsZWZ0OiAwO1xuICAgICAgICAgICAgICAgICAgICAgICAgaGVpZ2h0OiAxMDAlO1xuICAgICAgICAgICAgICAgICAgICAgICAgdHJhbnNpdGlvbjogYWxsIDAuMXMgZWFzZTtcbiAgICAgICAgICAgICAgICAgICAgICAgIHdpbGwtY2hhbmdlOiB3aWR0aDtcbiAgICAgICAgICAgICAgICAgICAgICAgIC5kcGxheWVyLXRodW1iIHtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgdG9wOiAwO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIHJpZ2h0OiA1cHg7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgbWFyZ2luLXRvcDogLTRweDtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICBtYXJnaW4tcmlnaHQ6IC0xMHB4O1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIGhlaWdodDogMTFweDtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICB3aWR0aDogMTFweDtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICBib3JkZXItcmFkaXVzOiA1MCU7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIHRyYW5zaXRpb246IGFsbCAuM3MgZWFzZS1pbi1vdXQ7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgdHJhbnNmb3JtOiBzY2FsZSgwKTtcbiAgICAgICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1zdWJ0aXRsZS1idG4ge1xuICAgICAgICAgICAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICAgICAgICAgICAgaGVpZ2h0OiAxMDAlO1xuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLXN1YnRpdGxlcyB7XG4gICAgICAgICAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgICAgICAgICBoZWlnaHQ6IDEwMCU7XG4gICAgICAgICAgICAuZHBsYXllci1zdWJ0aXRsZXMtYm94IHtcbiAgICAgICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICAgICAgcmlnaHQ6IDA7XG4gICAgICAgICAgICAgICAgYm90dG9tOiA1MHB4O1xuICAgICAgICAgICAgICAgIHRyYW5zZm9ybTogc2NhbGUoMCk7XG4gICAgICAgICAgICAgICAgd2lkdGg6IGZpdC1jb250ZW50O1xuICAgICAgICAgICAgICAgIG1heC13aWR0aDogMjQwcHg7XG4gICAgICAgICAgICAgICAgbWluLXdpZHRoOiAxMjBweDtcbiAgICAgICAgICAgICAgICBib3JkZXItcmFkaXVzOiAycHg7XG4gICAgICAgICAgICAgICAgYmFja2dyb3VuZDogcmdiYSgyOCwgMjgsIDI4LCAwLjkpO1xuICAgICAgICAgICAgICAgIHBhZGRpbmc6IDdweCAwO1xuICAgICAgICAgICAgICAgIHRyYW5zaXRpb246IGFsbCAuM3MgZWFzZS1pbi1vdXQ7XG4gICAgICAgICAgICAgICAgb3ZlcmZsb3c6IGF1dG87XG4gICAgICAgICAgICAgICAgei1pbmRleDogMjtcbiAgICAgICAgICAgICAgICAmLmRwbGF5ZXItc3VidGl0bGVzLXBhbmVsIHtcbiAgICAgICAgICAgICAgICAgICAgZGlzcGxheTogYmxvY2s7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgICYuZHBsYXllci1zdWJ0aXRsZXMtYm94LW9wZW4ge1xuICAgICAgICAgICAgICAgICAgICB0cmFuc2Zvcm06IHNjYWxlKDEpO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIC5kcGxheWVyLXN1YnRpdGxlcy1pdGVtIHtcbiAgICAgICAgICAgICAgICBoZWlnaHQ6IDMwcHg7XG4gICAgICAgICAgICAgICAgcGFkZGluZzogNXB4IDEwcHg7XG4gICAgICAgICAgICAgICAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgICAgICAgICAgICAgICBjdXJzb3I6IHBvaW50ZXI7XG4gICAgICAgICAgICAgICAgcG9zaXRpb246IHJlbGF0aXZlO1xuICAgICAgICAgICAgICAgICY6aG92ZXIge1xuICAgICAgICAgICAgICAgICAgICBiYWNrZ3JvdW5kLWNvbG9yOiByZ2JhKDI1NSwgMjU1LCAyNTUsIC4xKTtcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICB9XG4gICAgICAgIH1cbiAgICAgICAgLmRwbGF5ZXItc2V0dGluZyB7XG4gICAgICAgICAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgICAgICAgICBoZWlnaHQ6IDEwMCU7XG4gICAgICAgICAgICAuZHBsYXllci1zZXR0aW5nLWJveCB7XG4gICAgICAgICAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICAgICAgICAgIHJpZ2h0OiAwO1xuICAgICAgICAgICAgICAgIGJvdHRvbTogNTBweDtcbiAgICAgICAgICAgICAgICB0cmFuc2Zvcm06IHNjYWxlKDApO1xuICAgICAgICAgICAgICAgIHdpZHRoOiAxNTBweDtcbiAgICAgICAgICAgICAgICBib3JkZXItcmFkaXVzOiAycHg7XG4gICAgICAgICAgICAgICAgYmFja2dyb3VuZDogcmdiYSgyOCwgMjgsIDI4LCAwLjkpO1xuICAgICAgICAgICAgICAgIHBhZGRpbmc6IDdweCAwO1xuICAgICAgICAgICAgICAgIHRyYW5zaXRpb246IGFsbCAuM3MgZWFzZS1pbi1vdXQ7XG4gICAgICAgICAgICAgICAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgICAgICAgICAgICAgICB6LWluZGV4OiAyO1xuICAgICAgICAgICAgICAgICY+ZGl2IHtcbiAgICAgICAgICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgICAgICAgICAgICAgJi5kcGxheWVyLXNldHRpbmctb3JpZ2luLXBhbmVsIHtcbiAgICAgICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IGJsb2NrO1xuICAgICAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgICYuZHBsYXllci1zZXR0aW5nLWJveC1vcGVuIHtcbiAgICAgICAgICAgICAgICAgICAgdHJhbnNmb3JtOiBzY2FsZSgxKTtcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgJi5kcGxheWVyLXNldHRpbmctYm94LW5hcnJvdyB7XG4gICAgICAgICAgICAgICAgICAgIHdpZHRoOiA3MHB4O1xuICAgICAgICAgICAgICAgICAgICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgICYuZHBsYXllci1zZXR0aW5nLWJveC1zcGVlZCB7XG4gICAgICAgICAgICAgICAgICAgIC5kcGxheWVyLXNldHRpbmctb3JpZ2luLXBhbmVsIHtcbiAgICAgICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgLmRwbGF5ZXItc2V0dGluZy1zcGVlZC1wYW5lbCB7XG4gICAgICAgICAgICAgICAgICAgICAgICBkaXNwbGF5OiBibG9jaztcbiAgICAgICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIC5kcGxheWVyLXNldHRpbmctaXRlbSxcbiAgICAgICAgICAgIC5kcGxheWVyLXNldHRpbmctc3BlZWQtaXRlbSB7XG4gICAgICAgICAgICAgICAgaGVpZ2h0OiAzMHB4O1xuICAgICAgICAgICAgICAgIHBhZGRpbmc6IDVweCAxMHB4O1xuICAgICAgICAgICAgICAgIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gICAgICAgICAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICAgICAgICAgIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgICAgICAgICAgICAgICAmOmhvdmVyIHtcbiAgICAgICAgICAgICAgICAgICAgYmFja2dyb3VuZC1jb2xvcjogcmdiYSgyNTUsIDI1NSwgMjU1LCAuMSk7XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgfVxuICAgICAgICAgICAgLmRwbGF5ZXItc2V0dGluZy1kYW5tYWt1IHtcbiAgICAgICAgICAgICAgICBwYWRkaW5nOiA1cHggMDtcbiAgICAgICAgICAgICAgICAuZHBsYXllci1sYWJlbCB7XG4gICAgICAgICAgICAgICAgICAgIHBhZGRpbmc6IDAgMTBweDtcbiAgICAgICAgICAgICAgICAgICAgZGlzcGxheTogaW5saW5lO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAmOmhvdmVyIHtcbiAgICAgICAgICAgICAgICAgICAgLmRwbGF5ZXItbGFiZWwge1xuICAgICAgICAgICAgICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgICAgICAuZHBsYXllci1kYW5tYWt1LWJhci13cmFwIHtcbiAgICAgICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgICAgICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAmLmRwbGF5ZXItc2V0dGluZy1kYW5tYWt1LWFjdGl2ZSB7XG4gICAgICAgICAgICAgICAgICAgIC5kcGxheWVyLWxhYmVsIHtcbiAgICAgICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgLmRwbGF5ZXItZGFubWFrdS1iYXItd3JhcCB7XG4gICAgICAgICAgICAgICAgICAgICAgICBkaXNwbGF5OiBpbmxpbmUtYmxvY2s7XG4gICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICAgICAgLmRwbGF5ZXItZGFubWFrdS1iYXItd3JhcCB7XG4gICAgICAgICAgICAgICAgICAgIHBhZGRpbmc6IDAgMTBweDtcbiAgICAgICAgICAgICAgICAgICAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgICAgICAgICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgICAgICAgICAgICAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbiAgICAgICAgICAgICAgICAgICAgaGVpZ2h0OiAxMDAlO1xuICAgICAgICAgICAgICAgICAgICB3aWR0aDogMTAwJTtcbiAgICAgICAgICAgICAgICAgICAgLmRwbGF5ZXItZGFubWFrdS1iYXIge1xuICAgICAgICAgICAgICAgICAgICAgICAgcG9zaXRpb246IHJlbGF0aXZlO1xuICAgICAgICAgICAgICAgICAgICAgICAgdG9wOiA4LjVweDtcbiAgICAgICAgICAgICAgICAgICAgICAgIHdpZHRoOiAxMDAlO1xuICAgICAgICAgICAgICAgICAgICAgICAgaGVpZ2h0OiAzcHg7XG4gICAgICAgICAgICAgICAgICAgICAgICBiYWNrZ3JvdW5kOiAjZmZmO1xuICAgICAgICAgICAgICAgICAgICAgICAgdHJhbnNpdGlvbjogYWxsIDAuM3MgZWFzZS1pbi1vdXQ7XG4gICAgICAgICAgICAgICAgICAgICAgICAuZHBsYXllci1kYW5tYWt1LWJhci1pbm5lciB7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIGJvdHRvbTogMDtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICBsZWZ0OiAwO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIGhlaWdodDogMTAwJTtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICB0cmFuc2l0aW9uOiBhbGwgMC4xcyBlYXNlO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIGJhY2tncm91bmQ6ICNhYWE7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgd2lsbC1jaGFuZ2U6IHdpZHRoO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIC5kcGxheWVyLXRodW1iIHtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICB0b3A6IDA7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIHJpZ2h0OiA1cHg7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIG1hcmdpbi10b3A6IC00cHg7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIG1hcmdpbi1yaWdodDogLTEwcHg7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIGhlaWdodDogMTFweDtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgd2lkdGg6IDExcHg7XG4gICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgIGJvcmRlci1yYWRpdXM6IDUwJTtcbiAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICB0cmFuc2l0aW9uOiBhbGwgLjNzIGVhc2UtaW4tb3V0O1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgICAgICBiYWNrZ3JvdW5kOiAjYWFhO1xuICAgICAgICAgICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1mdWxsIHtcbiAgICAgICAgICAgIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgICAgICAgICAgIGhlaWdodDogMTAwJTtcbiAgICAgICAgICAgIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgICAgICAgICAgICY6aG92ZXIge1xuICAgICAgICAgICAgICAgIC5kcGxheWVyLWZ1bGwtaW4taWNvbiB7XG4gICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IGJsb2NrO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIC5kcGxheWVyLWZ1bGwtaW4taWNvbiB7XG4gICAgICAgICAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICAgICAgICAgIHRvcDogLTMwcHg7XG4gICAgICAgICAgICAgICAgei1pbmRleDogMTtcbiAgICAgICAgICAgICAgICBkaXNwbGF5OiBub25lO1xuICAgICAgICAgICAgfVxuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLXF1YWxpdHkge1xuICAgICAgICAgICAgcG9zaXRpb246IHJlbGF0aXZlO1xuICAgICAgICAgICAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICAgICAgICAgICAgaGVpZ2h0OiAxMDAlO1xuICAgICAgICAgICAgei1pbmRleDogMjtcbiAgICAgICAgICAgICY6aG92ZXIge1xuICAgICAgICAgICAgICAgIC5kcGxheWVyLXF1YWxpdHktbGlzdCB7XG4gICAgICAgICAgICAgICAgICAgIGRpc3BsYXk6IGJsb2NrO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICAuZHBsYXllci1xdWFsaXR5LW1hc2sge1xuICAgICAgICAgICAgICAgICAgICBkaXNwbGF5OiBibG9jaztcbiAgICAgICAgICAgICAgICB9XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICAuZHBsYXllci1xdWFsaXR5LW1hc2sge1xuICAgICAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICAgICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgICAgICAgICAgICAgIGJvdHRvbTogMzhweDtcbiAgICAgICAgICAgICAgICBsZWZ0OiAtMThweDtcbiAgICAgICAgICAgICAgICB3aWR0aDogODBweDtcbiAgICAgICAgICAgICAgICBwYWRkaW5nLWJvdHRvbTogMTJweDtcbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIC5kcGxheWVyLXF1YWxpdHktbGlzdCB7XG4gICAgICAgICAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICAgICAgICAgICAgICBmb250LXNpemU6IDEycHg7XG4gICAgICAgICAgICAgICAgd2lkdGg6IDgwcHg7XG4gICAgICAgICAgICAgICAgYm9yZGVyLXJhZGl1czogMnB4O1xuICAgICAgICAgICAgICAgIGJhY2tncm91bmQ6IHJnYmEoMjgsIDI4LCAyOCwgMC45KTtcbiAgICAgICAgICAgICAgICBwYWRkaW5nOiA1cHggMDtcbiAgICAgICAgICAgICAgICB0cmFuc2l0aW9uOiBhbGwgLjNzIGVhc2UtaW4tb3V0O1xuICAgICAgICAgICAgICAgIG92ZXJmbG93OiBoaWRkZW47XG4gICAgICAgICAgICAgICAgY29sb3I6ICNmZmY7XG4gICAgICAgICAgICAgICAgdGV4dC1hbGlnbjogY2VudGVyO1xuICAgICAgICAgICAgfVxuICAgICAgICAgICAgLmRwbGF5ZXItcXVhbGl0eS1pdGVtIHtcbiAgICAgICAgICAgICAgICBoZWlnaHQ6IDI1cHg7XG4gICAgICAgICAgICAgICAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgICAgICAgICAgICAgICBjdXJzb3I6IHBvaW50ZXI7XG4gICAgICAgICAgICAgICAgbGluZS1oZWlnaHQ6IDI1cHg7XG4gICAgICAgICAgICAgICAgJjpob3ZlciB7XG4gICAgICAgICAgICAgICAgICAgIGJhY2tncm91bmQtY29sb3I6IHJnYmEoMjU1LCAyNTUsIDI1NSwgLjEpO1xuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgIH1cbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1jb21tZW50IHtcbiAgICAgICAgICAgIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgICAgICAgICAgIGhlaWdodDogMTAwJTtcbiAgICAgICAgfVxuICAgICAgICAuZHBsYXllci1sYWJlbCB7XG4gICAgICAgICAgICBjb2xvcjogI2VlZTtcbiAgICAgICAgICAgIGZvbnQtc2l6ZTogMTNweDtcbiAgICAgICAgICAgIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgICAgICAgICAgIHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG4gICAgICAgICAgICB3aGl0ZS1zcGFjZTogbm93cmFwO1xuICAgICAgICB9XG4gICAgICAgIC5kcGxheWVyLXRvZ2dsZSB7XG4gICAgICAgICAgICB3aWR0aDogMzJweDtcbiAgICAgICAgICAgIGhlaWdodDogMjBweDtcbiAgICAgICAgICAgIHRleHQtYWxpZ246IGNlbnRlcjtcbiAgICAgICAgICAgIGZvbnQtc2l6ZTogMDtcbiAgICAgICAgICAgIHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG4gICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICB0b3A6IDVweDtcbiAgICAgICAgICAgIHJpZ2h0OiAxMHB4O1xuICAgICAgICAgICAgaW5wdXQge1xuICAgICAgICAgICAgICAgIG1heC1oZWlnaHQ6IDA7XG4gICAgICAgICAgICAgICAgbWF4LXdpZHRoOiAwO1xuICAgICAgICAgICAgICAgIGRpc3BsYXk6IG5vbmU7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICBpbnB1dCtsYWJlbCB7XG4gICAgICAgICAgICAgICAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICAgICAgICAgICAgICAgIHBvc2l0aW9uOiByZWxhdGl2ZTtcbiAgICAgICAgICAgICAgICBib3gtc2hhZG93OiByZ2IoMjIzLCAyMjMsIDIyMykgMCAwIDAgMCBpbnNldDtcbiAgICAgICAgICAgICAgICBib3JkZXI6IDFweCBzb2xpZCByZ2IoMjIzLCAyMjMsIDIyMyk7XG4gICAgICAgICAgICAgICAgaGVpZ2h0OiAyMHB4O1xuICAgICAgICAgICAgICAgIHdpZHRoOiAzMnB4O1xuICAgICAgICAgICAgICAgIGJvcmRlci1yYWRpdXM6IDEwcHg7XG4gICAgICAgICAgICAgICAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgICAgICAgICAgICAgICBjdXJzb3I6IHBvaW50ZXI7XG4gICAgICAgICAgICAgICAgdHJhbnNpdGlvbjogLjJzIGVhc2UtaW4tb3V0O1xuICAgICAgICAgICAgfVxuICAgICAgICAgICAgaW5wdXQrbGFiZWw6YmVmb3JlIHtcbiAgICAgICAgICAgICAgICBjb250ZW50OiBcIlwiO1xuICAgICAgICAgICAgICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICAgICAgICAgICAgICBkaXNwbGF5OiBibG9jaztcbiAgICAgICAgICAgICAgICBoZWlnaHQ6IDE4cHg7XG4gICAgICAgICAgICAgICAgd2lkdGg6IDE4cHg7XG4gICAgICAgICAgICAgICAgdG9wOiAwO1xuICAgICAgICAgICAgICAgIGxlZnQ6IDA7XG4gICAgICAgICAgICAgICAgYm9yZGVyLXJhZGl1czogMTVweDtcbiAgICAgICAgICAgICAgICB0cmFuc2l0aW9uOiAuMnMgZWFzZS1pbi1vdXQ7XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICBpbnB1dCtsYWJlbDphZnRlciB7XG4gICAgICAgICAgICAgICAgY29udGVudDogXCJcIjtcbiAgICAgICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICAgICAgZGlzcGxheTogYmxvY2s7XG4gICAgICAgICAgICAgICAgbGVmdDogMDtcbiAgICAgICAgICAgICAgICB0b3A6IDA7XG4gICAgICAgICAgICAgICAgYm9yZGVyLXJhZGl1czogMTVweDtcbiAgICAgICAgICAgICAgICBiYWNrZ3JvdW5kOiAjZmZmO1xuICAgICAgICAgICAgICAgIHRyYW5zaXRpb246IC4ycyBlYXNlLWluLW91dDtcbiAgICAgICAgICAgICAgICBib3gtc2hhZG93OiAwIDFweCAzcHggcmdiYSgwLCAwLCAwLCAwLjQpO1xuICAgICAgICAgICAgICAgIGhlaWdodDogMThweDtcbiAgICAgICAgICAgICAgICB3aWR0aDogMThweDtcbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIGlucHV0OmNoZWNrZWQrbGFiZWwge1xuICAgICAgICAgICAgICAgIGJvcmRlci1jb2xvcjogcmdiYSgyNTUsIDI1NSwgMjU1LCAwLjUpO1xuICAgICAgICAgICAgfVxuICAgICAgICAgICAgaW5wdXQ6Y2hlY2tlZCtsYWJlbDpiZWZvcmUge1xuICAgICAgICAgICAgICAgIHdpZHRoOiAzMHB4O1xuICAgICAgICAgICAgICAgIGJhY2tncm91bmQ6IHJnYmEoMjU1LCAyNTUsIDI1NSwgMC41KTtcbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIGlucHV0OmNoZWNrZWQrbGFiZWw6YWZ0ZXIge1xuICAgICAgICAgICAgICAgIGxlZnQ6IDEycHg7XG4gICAgICAgICAgICB9XG4gICAgICAgIH1cbiAgICB9XG59XG5cbi5kcGxheWVyLW1vYmlsZS1wbGF5IHtcbiAgICBkaXNwbGF5OiBub25lO1xuICAgIHdpZHRoOiA1MHB4O1xuICAgIGhlaWdodDogNTBweDtcbiAgICBib3JkZXI6IG5vbmU7XG4gICAgYmFja2dyb3VuZC1jb2xvcjogdHJhbnNwYXJlbnQ7XG4gICAgb3V0bGluZTogbm9uZTtcbiAgICBjdXJzb3I6IHBvaW50ZXI7XG4gICAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgYm90dG9tOiAwO1xuICAgIG9wYWNpdHk6IDAuODtcbiAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgbGVmdDogNTAlO1xuICAgIHRvcDogNTAlO1xuICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlKC01MCUsIC01MCUpO1xufSIsIi5kcGxheWVyLWRhbm1ha3Uge1xuICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICBsZWZ0OiAwO1xuICAgIHJpZ2h0OiAwO1xuICAgIHRvcDogMDtcbiAgICBib3R0b206IDA7XG4gICAgZm9udC1zaXplOiAyMnB4O1xuICAgIGNvbG9yOiAjZmZmO1xuICAgIC5kcGxheWVyLWRhbm1ha3UtaXRlbSB7XG4gICAgICAgIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgICAgICAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gICAgICAgIHVzZXItc2VsZWN0OiBub25lO1xuICAgICAgICBjdXJzb3I6IGRlZmF1bHQ7XG4gICAgICAgIHdoaXRlLXNwYWNlOiBub3dyYXA7XG4gICAgICAgIHRleHQtc2hhZG93OiAuNXB4IC41cHggLjVweCByZ2JhKDAsIDAsIDAsIC41KTtcbiAgICAgICAgJi0tZGVtbyB7XG4gICAgICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgICAgICB2aXNpYmlsaXR5OiBoaWRkZW47XG4gICAgICAgIH1cbiAgICB9XG4gICAgLmRwbGF5ZXItZGFubWFrdS1yaWdodCB7XG4gICAgICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICAgICAgcmlnaHQ6IDA7XG4gICAgICAgIHRyYW5zZm9ybTogdHJhbnNsYXRlWCgxMDAlKTtcbiAgICAgICAgJi5kcGxheWVyLWRhbm1ha3UtbW92ZSB7XG4gICAgICAgICAgICB3aWxsLWNoYW5nZTogdHJhbnNmb3JtO1xuICAgICAgICAgICAgYW5pbWF0aW9uLW5hbWU6ICdkYW5tYWt1JztcbiAgICAgICAgICAgIGFuaW1hdGlvbi10aW1pbmctZnVuY3Rpb246IGxpbmVhcjtcbiAgICAgICAgICAgIGFuaW1hdGlvbi1wbGF5LXN0YXRlOiBwYXVzZWQ7XG4gICAgICAgIH1cbiAgICB9XG4gICAgQGtleWZyYW1lcyBkYW5tYWt1IHtcbiAgICAgICAgZnJvbSB7XG4gICAgICAgICAgICB0cmFuc2Zvcm06IHRyYW5zbGF0ZVgoMTAwJSk7XG4gICAgICAgIH1cbiAgICB9XG4gICAgLmRwbGF5ZXItZGFubWFrdS10b3AsXG4gICAgLmRwbGF5ZXItZGFubWFrdS1ib3R0b20ge1xuICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgIHdpZHRoOiAxMDAlO1xuICAgICAgICB0ZXh0LWFsaWduOiBjZW50ZXI7XG4gICAgICAgIHZpc2liaWxpdHk6IGhpZGRlbjtcbiAgICAgICAgJi5kcGxheWVyLWRhbm1ha3UtbW92ZSB7XG4gICAgICAgICAgICB3aWxsLWNoYW5nZTogdmlzaWJpbGl0eTtcbiAgICAgICAgICAgIGFuaW1hdGlvbi1uYW1lOiAnZGFubWFrdS1jZW50ZXInO1xuICAgICAgICAgICAgYW5pbWF0aW9uLXRpbWluZy1mdW5jdGlvbjogbGluZWFyO1xuICAgICAgICAgICAgYW5pbWF0aW9uLXBsYXktc3RhdGU6IHBhdXNlZDtcbiAgICAgICAgfVxuICAgIH1cbiAgICBAa2V5ZnJhbWVzIGRhbm1ha3UtY2VudGVyIHtcbiAgICAgICAgZnJvbSB7XG4gICAgICAgICAgICB2aXNpYmlsaXR5OiB2aXNpYmxlO1xuICAgICAgICB9XG4gICAgICAgIHRvIHtcbiAgICAgICAgICAgIHZpc2liaWxpdHk6IHZpc2libGU7XG4gICAgICAgIH1cbiAgICB9XG59IiwiLmRwbGF5ZXItbG9nbyB7XG4gICAgcG9pbnRlci1ldmVudHM6IG5vbmU7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIGxlZnQ6IDIwcHg7XG4gICAgdG9wOiAyMHB4O1xuICAgIG1heC13aWR0aDogNTBweDtcbiAgICBtYXgtaGVpZ2h0OiA1MHB4O1xuICAgIGltZyB7XG4gICAgICAgIG1heC13aWR0aDogMTAwJTtcbiAgICAgICAgbWF4LWhlaWdodDogMTAwJTtcbiAgICAgICAgYmFja2dyb3VuZDogbm9uZTtcbiAgICB9XG59IiwiLmRwbGF5ZXItbWVudSB7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIHdpZHRoOiAxNzBweDtcbiAgICBib3JkZXItcmFkaXVzOiAycHg7XG4gICAgYmFja2dyb3VuZDogcmdiYSgyOCwgMjgsIDI4LCAwLjg1KTtcbiAgICBwYWRkaW5nOiA1cHggMDtcbiAgICBvdmVyZmxvdzogaGlkZGVuO1xuICAgIHotaW5kZXg6IDM7XG4gICAgZGlzcGxheTogbm9uZTtcbiAgICAmLmRwbGF5ZXItbWVudS1zaG93IHtcbiAgICAgICAgZGlzcGxheTogYmxvY2s7XG4gICAgfVxuICAgIC5kcGxheWVyLW1lbnUtaXRlbSB7XG4gICAgICAgIGhlaWdodDogMzBweDtcbiAgICAgICAgYm94LXNpemluZzogYm9yZGVyLWJveDtcbiAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICAmOmhvdmVyIHtcbiAgICAgICAgICAgIGJhY2tncm91bmQtY29sb3I6IHJnYmEoMjU1LCAyNTUsIDI1NSwgLjEpO1xuICAgICAgICB9XG4gICAgICAgIGEge1xuICAgICAgICAgICAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICAgICAgICAgICAgcGFkZGluZzogMCAxMHB4O1xuICAgICAgICAgICAgbGluZS1oZWlnaHQ6IDMwcHg7XG4gICAgICAgICAgICBjb2xvcjogI2VlZTtcbiAgICAgICAgICAgIGZvbnQtc2l6ZTogMTNweDtcbiAgICAgICAgICAgIGRpc3BsYXk6IGlubGluZS1ibG9jaztcbiAgICAgICAgICAgIHZlcnRpY2FsLWFsaWduOiBtaWRkbGU7XG4gICAgICAgICAgICB3aWR0aDogMTAwJTtcbiAgICAgICAgICAgIGJveC1zaXppbmc6IGJvcmRlci1ib3g7XG4gICAgICAgICAgICB3aGl0ZS1zcGFjZTogbm93cmFwO1xuICAgICAgICAgICAgdGV4dC1vdmVyZmxvdzogZWxsaXBzaXM7XG4gICAgICAgICAgICBvdmVyZmxvdzogaGlkZGVuO1xuICAgICAgICAgICAgJjpob3ZlciB7XG4gICAgICAgICAgICAgICAgdGV4dC1kZWNvcmF0aW9uOiBub25lO1xuICAgICAgICAgICAgfVxuICAgICAgICB9XG4gICAgfVxufSIsIi5kcGxheWVyLW5vdGljZS1saXN0e1xuICAgIHBvc2l0aW9uOiBhYnNvbHV0ZTtcbiAgICBib3R0b206IDYwcHg7XG4gICAgbGVmdDogMjBweDtcblxuICAgIC5kcGxheWVyLW5vdGljZSB7XG4gICAgICAgIGJvcmRlci1yYWRpdXM6IDJweDtcbiAgICAgICAgYmFja2dyb3VuZDogcmdiYSgyOCwgMjgsIDI4LCAwLjkpO1xuICAgICAgICB0cmFuc2l0aW9uOiBhbGwgLjNzIGVhc2UtaW4tb3V0O1xuICAgICAgICBvdmVyZmxvdzogaGlkZGVuO1xuICAgICAgICBjb2xvcjogI2ZmZjtcbiAgICAgICAgZGlzcGxheTogdGFibGU7XG4gICAgICAgIHBvaW50ZXItZXZlbnRzOiBub25lO1xuICAgICAgICBhbmltYXRpb246IHNob3dOb3RpY2UgLjNzIGVhc2UgMSBmb3J3YXJkcztcbiAgICB9XG5cbiAgICAucmVtb3ZlLW5vdGljZXtcbiAgICAgICAgYW5pbWF0aW9uOiByZW1vdmVOb3RpY2UgLjNzIGVhc2UgMSBmb3J3YXJkcztcbiAgICB9XG59XG5cbkBrZXlmcmFtZXMgc2hvd05vdGljZSB7XG4gICAgZnJvbSB7XG4gICAgICAgIHBhZGRpbmc6IDA7XG4gICAgICAgIGZvbnQtc2l6ZTogMDtcbiAgICAgICAgbWFyZ2luLXRvcDogMDtcbiAgICB9XG4gICAgdG8ge1xuICAgICAgICBwYWRkaW5nOiA3cHggMjBweDtcbiAgICAgICAgZm9udC1zaXplOiAxNHB4O1xuICAgICAgICBtYXJnaW4tdG9wOiA1cHg7XG4gICAgfVxufVxuXG5Aa2V5ZnJhbWVzIHJlbW92ZU5vdGljZSB7XG4gICAgMCV7XG4gICAgICAgIHBhZGRpbmc6IDdweCAyMHB4O1xuICAgICAgICBmb250LXNpemU6IDE0cHg7XG4gICAgICAgIG1hcmdpbi10b3A6IDVweDtcbiAgICB9XG4gICAgMjAle1xuICAgICAgICBmb250LXNpemU6IDEycHg7XG4gICAgfVxuICAgIDIxJXtcbiAgICAgICAgZm9udC1zaXplOiAwO1xuICAgICAgICBwYWRkaW5nOiA3cHggMTBweDtcbiAgICB9XG4gICAgMTAwJXtcbiAgICAgICAgcGFkZGluZzogMDtcbiAgICAgICAgbWFyZ2luLXRvcDogMDtcbiAgICAgICAgZm9udC1zaXplOiAwO1xuICAgIH1cbn1cbiIsIi5kcGxheWVyLXN1YnRpdGxlIHtcbiAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgYm90dG9tOiA0MHB4O1xuICAgIHdpZHRoOiA5MCU7XG4gICAgbGVmdDogNSU7XG4gICAgdGV4dC1hbGlnbjogY2VudGVyO1xuICAgIGNvbG9yOiAjZmZmO1xuICAgIHRleHQtc2hhZG93OiAwLjVweCAwLjVweCAwLjVweCByZ2JhKDAsIDAsIDAsIDAuNSk7XG4gICAgZm9udC1zaXplOiAyMHB4O1xuICAgICYuZHBsYXllci1zdWJ0aXRsZS1oaWRlIHtcbiAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICB9XG59IiwiLmRwbGF5ZXItaW5mby1wYW5lbCB7XG4gICAgcG9zaXRpb246IGFic29sdXRlO1xuICAgIHRvcDogMTBweDtcbiAgICBsZWZ0OiAxMHB4O1xuICAgIHdpZHRoOiA0MDBweDtcbiAgICBiYWNrZ3JvdW5kOiByZ2JhKDI4LCAyOCwgMjgsIDAuOCk7XG4gICAgcGFkZGluZzogMTBweDtcbiAgICBjb2xvcjogI2ZmZjtcbiAgICBmb250LXNpemU6IDEycHg7XG4gICAgYm9yZGVyLXJhZGl1czogMnB4O1xuXG4gICAgJi1oaWRlIHtcbiAgICAgICAgZGlzcGxheTogbm9uZTtcbiAgICB9XG5cbiAgICAuZHBsYXllci1pbmZvLXBhbmVsLWNsb3NlIHtcbiAgICAgICAgY3Vyc29yOiBwb2ludGVyO1xuICAgICAgICBwb3NpdGlvbjogYWJzb2x1dGU7XG4gICAgICAgIHJpZ2h0OiAxMHB4O1xuICAgICAgICB0b3A6IDEwcHg7XG4gICAgfVxuXG4gICAgLmRwbGF5ZXItaW5mby1wYW5lbC1pdGVtIHtcbiAgICAgICAgJiA+IHNwYW4ge1xuICAgICAgICAgICAgZGlzcGxheTogaW5saW5lLWJsb2NrO1xuICAgICAgICAgICAgdmVydGljYWwtYWxpZ246IG1pZGRsZTtcbiAgICAgICAgICAgIGxpbmUtaGVpZ2h0OiAxNXB4O1xuICAgICAgICAgICAgd2hpdGUtc3BhY2U6IG5vd3JhcDtcbiAgICAgICAgICAgIHRleHQtb3ZlcmZsb3c6IGVsbGlwc2lzO1xuICAgICAgICAgICAgb3ZlcmZsb3c6IGhpZGRlbjtcbiAgICAgICAgfVxuICAgIH1cblxuICAgIC5kcGxheWVyLWluZm8tcGFuZWwtaXRlbS10aXRsZSB7XG4gICAgICAgIHdpZHRoOiAxMDBweDtcbiAgICAgICAgdGV4dC1hbGlnbjogcmlnaHQ7XG4gICAgICAgIG1hcmdpbi1yaWdodDogMTBweDtcbiAgICB9XG4gICAgXG4gICAgLmRwbGF5ZXItaW5mby1wYW5lbC1pdGVtLWRhdGEge1xuICAgICAgICB3aWR0aDogMjYwcHg7XG4gICAgfVxufSJdLCJzb3VyY2VSb290IjoiIn0= */
    </style>

    <link rel="stylesheet" href="{{asset ('chain/invite/app/LiangHua.ae23a3f8.css')}}">
    <link rel="stylesheet" href="{{asset ('chain/invite/app/TuanDuiBottomSwiper.a62d7552.css')}}">

    <link rel="stylesheet" href="{{asset ('chain/invite/app/MyTeam.1d01b98d.css')}}">
  
    <link rel="stylesheet" href="{{asset ('chain/invite/app/MyCenter.7d1dd8ec.css')}}">

    <link rel="stylesheet" href="{{asset ('chain/invite/app/CashWheel.d041077f.css')}}">
  
    <link rel="stylesheet" href="{{asset ('chain/invite/app/AboutUs.daba8825.css')}}">
    
    <link rel="stylesheet" href="{{asset ('chain/invite/app/Header.c80a98c2.css')}}">

    <link rel="stylesheet" href="{{asset ('chain/invite/app/Rule.edfa1880.css')}}">

    <link rel="stylesheet" href="{{asset ('chain/invite/app/ChangePwd.0ee7b1e0.css')}}">
 
    <link rel="stylesheet" href="{{asset ('chain/invite/app/TaskCenter.ab9d7f3c.css')}}">

</head>

<body __processed_27be0a0f-c158-4b10-8415-336ee062cb89__="true" class=""
    bis_register="W3sibWFzdGVyIjp0cnVlLCJleHRlbnNpb25JZCI6ImVwcGlvY2VtaG1ubGJoanBsY2drb2ZjaWllZ29tY29uIiwiYWRibG9ja2VyU3RhdHVzIjp7IkRJU1BMQVkiOiJkaXNhYmxlZCIsIkZBQ0VCT09LIjoiZGlzYWJsZWQiLCJUV0lUVEVSIjoiZGlzYWJsZWQiLCJSRURESVQiOiJkaXNhYmxlZCIsIlBJTlRFUkVTVCI6ImRpc2FibGVkIiwiSU5TVEFHUkFNIjoiZGlzYWJsZWQiLCJMSU5LRURJTiI6ImRpc2FibGVkIiwiQ09ORklHIjoiZGlzYWJsZWQifSwidmVyc2lvbiI6IjIuMC4yNCIsInNjb3JlIjoyMDAyNH1d">
    <div class="loading" id="app-loading" style="display: none;" bis_skin_checked="1">
        <div class="loading-icon" bis_skin_checked="1"></div>
        <div class="loading-text" bis_skin_checked="1">Loading...</div>
    </div>
    <div id="app" data-v-app="" bis_skin_checked="1">
        <div class="v_app" bis_skin_checked="1">
            <div class="v_my_team g-flex-column main-bottom-bag" data-v-47136a41="" bis_skin_checked="1">
                <div class="v-head new-header g-flex-align-center" data-v-47136a41="" bis_skin_checked="1">
                    <div class="v-head-back-icon g-flex-align-center" data-v-47136a41="" bis_skin_checked="1" onclick="window.location.href='{{route ('dashboard')}}'"><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAD4AAAA4CAYAAAClmEtZAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAA0dpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuNi1jMTQ4IDc5LjE2NDAzNiwgMjAxOS8wOC8xMy0wMTowNjo1NyAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtcE1NOkRvY3VtZW50SUQ9InhtcC5kaWQ6MzM0MTg4QjZGRjRGMTFFRjlBRTFENTNGMzBFNzZGMjIiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6MzM0MTg4QjVGRjRGMTFFRjlBRTFENTNGMzBFNzZGMjIiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIDIxLjAgKFdpbmRvd3MpIj4gPHhtcE1NOkRlcml2ZWRGcm9tIHN0UmVmOmluc3RhbmNlSUQ9ImFkb2JlOmRvY2lkOnBob3Rvc2hvcDo5ZDUxYmMwNi1kYjQ2LTdkNDctYWZkNi00N2U1MmU5ZTM3YmEiIHN0UmVmOmRvY3VtZW50SUQ9ImFkb2JlOmRvY2lkOnBob3Rvc2hvcDo5ZDUxYmMwNi1kYjQ2LTdkNDctYWZkNi00N2U1MmU5ZTM3YmEiLz4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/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" alt="" data-v-47136a41="">
                    </div>
                    <div class="v-head-title g-flex-align-center g-flex-justify-center" data-v-47136a41=""
                        bis_skin_checked="1"></div>
                    <div class="v-head-right g-flex-align-center" data-v-47136a41="" bis_skin_checked="1"><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADsAAAA7CAYAAADFJfKzAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAA0dpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuNi1jMTQ4IDc5LjE2NDAzNiwgMjAxOS8wOC8xMy0wMTowNjo1NyAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtcE1NOkRvY3VtZW50SUQ9InhtcC5kaWQ6OTA4NjdBRjFGRjQxMTFFRkIwMzlENkMyRDlCNDI5QkQiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6OTA4NjdBRjBGRjQxMTFFRkIwMzlENkMyRDlCNDI5QkQiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIDIxLjAgKFdpbmRvd3MpIj4gPHhtcE1NOkRlcml2ZWRGcm9tIHN0UmVmOmluc3RhbmNlSUQ9ImFkb2JlOmRvY2lkOnBob3Rvc2hvcDo5ZDUxYmMwNi1kYjQ2LTdkNDctYWZkNi00N2U1MmU5ZTM3YmEiIHN0UmVmOmRvY3VtZW50SUQ9ImFkb2JlOmRvY2lkOnBob3Rvc2hvcDo5ZDUxYmMwNi1kYjQ2LTdkNDctYWZkNi00N2U1MmU5ZTM3YmEiLz4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/eHBhY2tldCBlbmQ9InIiPz7w/cQ/AAADrklEQVR42uyaW0gUURjHz7jrbdXsIitGRkTZPSipQMjooV6CEikKgwx76CEhKnqooF67UBD0XFGRQURJBUUXwYouBJKG9GAI3Ugot1Lzujv9P+Zb2pYz42zOrOPu+eAHOjvn8j+Xb75z0XRdF+liGSKNTIlVYpVYJXY0qwCPQBg8AdUgK1XFbmHBVPZKUA9yU1VsOcjhv6lHl4PMVBXrj/ufhnNfKorNB764ZxqYnUpiqZwpYDMoifuN5ut+sBBku1oLio2TQCk4A76BsP6vRcAA6AK1btZDS8JCoAbsBWVg8ijvfgSPwVnQ4nRF3BS7CNSCjWBegmnvg/PgFhjyslhyQJVgN9hq8s5T0AyCoAoUSd55B66A26DVa3OWGm4Wz7u3utxCoAms4TSF4Bho53krs5tgPcgfax2dEpoNykGDSYWH2QGRk5opSb8ONIIek/TUGHWgwAtit4E3Fr3zggVRT2ZI0meCIDgJ+iTpR7ghLoKc8RJbBI6DTosePQfmA7+N/IpBDWgxya8XNINdPG2SIjYPbADXwS+TirWCfSbD1grq+UpwwmKkvAdH+Pvtutgy8Mqi9a+Bqv9p/RiywGGLcsjZVSdDbIWk8CHQAU7z3HTKH6xl59UtKbM+kbycjI07wCFwAPx0MN8msAfckfw2PF4Lgeeg0aVo7At46aVVz4CToV2cRcCgl8T6XF5Q+LwkVu0uKrFKrBKrxCqxSqwSq8QqsRZLq7DLdR2x+czU/AkWGGChkyS/0TGkxu84bb9N8g1wmXnc2P1OiC0Fq8AMznCx5J0FYKcwDrCctpAwNt7jjZ71gmm8xLwLOs0ysXsicEEYu/u5Hp+WVM+6sYqlhXPWBPBB/VbTyK6D+jpBHG6uE3P2qDBO5JZymoiHBGpcnw/ghuWLNocxbYmsZieUaVNsmMlIoFF1STrNhlh6n8527wmLHUctnW6l+l0aVnQ3gg6j6WLIJ9AujJ3HYUkgoPHI8bNzWSKMw+vPwrgU1sM97kmxJHQ7OAimc0DQBh5y5dtYQNSKwRwWSbfdVrB4+n6e4s9JyJFecGEYU3R1WRjXC2LDum6udI/4u7+sceRFPVogjJP42A6gAIFO5lu92rPkWEok5QSZcVuouCGWApAGznvZGPJ5DS7xnBdeHcbRHtkEdoC5oJCHd8CkgXUe3t/BD3ZoV4VxaybsdbHR+ZjPiwa6hVrOjogWFVNjghMS18Xz8gF4xgHCoFNeOC2/s2qnQolVYieW/RFgAM09lNL8DowCAAAAAElFTkSuQmCC" alt="" data-v-47136a41="">
                        <div class="v-head-language-img g-flex-justify-center g-flex-align-center" data-v-47136a41=""
                            bis_skin_checked="1"><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADsAAAA7CAYAAADFJfKzAAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAA0dpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDUuNi1jMTQ4IDc5LjE2NDAzNiwgMjAxOS8wOC8xMy0wMTowNjo1NyAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtcE1NOkRvY3VtZW50SUQ9InhtcC5kaWQ6OTREQ0M3MzhGRjQxMTFFRkFCOUFCMjdFRDU3NTQwQjYiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6OTREQ0M3MzdGRjQxMTFFRkFCOUFCMjdFRDU3NTQwQjYiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIDIxLjAgKFdpbmRvd3MpIj4gPHhtcE1NOkRlcml2ZWRGcm9tIHN0UmVmOmluc3RhbmNlSUQ9ImFkb2JlOmRvY2lkOnBob3Rvc2hvcDo5ZDUxYmMwNi1kYjQ2LTdkNDctYWZkNi00N2U1MmU5ZTM3YmEiIHN0UmVmOmRvY3VtZW50SUQ9ImFkb2JlOmRvY2lkOnBob3Rvc2hvcDo5ZDUxYmMwNi1kYjQ2LTdkNDctYWZkNi00N2U1MmU5ZTM3YmEiLz4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/eHBhY2tldCBlbmQ9InIiPz6xpVSQAAAIsElEQVR42uyaaWxUVRTHZ7pRaMtOZbFUqWwFhLLKEmQRQVCCggE1CCgufACNEiMSglGJMZFoED9AFFCCQtg3FUFFFtkXQTRgS2lpoQVkaaF0Y8b/Sf4vObm+N50307JIb/JLpzN37rxz77lnu9fr9/s9d0uL8NxFrVrYamGrhb2zWlQVjOnl30TQE7QGaaA934sHNYC4gWvgLMgFWeB3sBfsB+XsU3kPVgWupxsYz791QS2QQLwO3ykmheAySAcnwBJw9HYTVrbDU2Ag6EBBY8IcUwQ/AHaBDeC3Wy1sLHgIDAJPgrY2fUqotlbLpQD1QH9lN3xUXbtJ2gKWgq0gI+SnFWFDpB4YB474/9tOg+2kAPj4vryeBWJBO7ADlPOzMnAcLAXHwGVjTPnufNAdRIXyzKEIKdqQAN4EeephbvCB9oIXQRwYYTzwCpDKcSLBKJCuPt8EokEP8Ck4CYqNMWSCBoCaN0PY+mABuKBWTFomGA+aqJVbbjzoCxTSGisGzFMCZbNPPCcrDSw0xijjJL9W1cI2Aqu5gla7Cj6nesWpvkPBFdVvLWhtM6as4h4lyE5QQ32eBMZyRXXLoAZVibB1wXTjB8+B90Fzo6+o4jTVr5QqHWMzrqz0ItVX9monEKH6yOuHwTrj9w/y/aBkiHJhdcXavqreywfzwFxw3ujfgu5H2g1wkv6y1GZs+fwI/WtdWuMBIBNcUZb6VwYh8vox9usIZoACjl9eGda4P9inZvQieI8W2a7/GGV4roO5oGmA8UWVNyst2ABaOPTtAjZyXKstpboHlCOY2Fgin+dAV/5fBBaDOeCSw3dSwH18Lau50Wb1dfsL/MHXkVyx2g59JdD4COxT741mSBoZbiIwhmpltdNU338CfOd+9cN+qnFZBdHSWfVMTUHDAP0lKFlpvDeWcXjIwsrno0Bz/i+r8wmjGH8ATWig9qME98crim3Yr1D9blKA/mUUdr56bwjoEmrWE0Oj9CBXyc+MZBlDQLsWzxAwWT20TNSHTALibX5TEoCr7OdT7/cGh8Bhh9/KAd+Ap2nY4qmBW/mZ342wkdyr9dXgK2g1tbomU+2agSbcOykq3ZO9+3Ywkauh6oMohOzlPMbUeUwFz6n9u5xZlizOI2A7WOA2ERA1+kU9+LdgMqgJGoNU0IeJQIebkHuLgMfAbgqUTeFlMn9Qe3wheJ3uKOiVFUHuMYxMPP2aGK04m+/4DFvgo/W2EnGfQ7Lv5Xdq0Kfr8azPE4lsk2n0q4speKESNolFg01uhNWm/DoYR4uXaDyQbtlM1utzbLHcH6igocDGKsdxvGbcf5OMwEXGaWTzW6JZM+na/JzQKKp+ilsD1UYJKzN+r00f2T/fsYySRWs9Cwzj55c5wzkBrLflwjJopCapVZ0NfqZdSOWe7EIfHMmJiqPVt7SpqYoJgha2uRJWO+sz3CNiJf9mQHBaqWixKr+Ucl8FUyGQB75gqHcGLfIh2o8fqaZprIy0s3k+0YJOboVNMvxwEX9wFYU94/C9BoYAZS6MUJEhrB7rCjVIWM/JHkIXlar6RXN1XQlbX70+SyE/CyJAiLUxWMG2YuP/aId+5XyeVdznL9Gg1lR2IOS6sdR/pgYhqCfM8qc3hLHEz06ht/BUhrD/+yK5X830GEYoc1jPdbM6rup/IYwlajyRObRHuUpXwpao/Sdh4ATQirGnGKiDQew7t5oTaxPwO7UetMjDlFW2Wp5bYXMZ+1oPXIvxqhTCe9G/ZrJ6n65W5YIRX0e7sMi1jP8vqtd16CGkNv0A6AcedZjsXLfCHubgMXQhkWq1hpEcOv2tjJ7OM8XTmVPjCoIKPTENDYsrcW9nBhUS5HQHQ20K6VZQ4WUgk+VW2IOq1mOdxUTQ0kVzYImqnicernQTNYaEboNdhIs9DBUWKzvd8LdawEKufgJPGKKoWX+6FTaDA1rq9TX4gulabwfHnWzs0yQm+24SAb1/mwcwUhK9fcxEYKmKn/MZcbkSdo+qBnoZj4qffYsrJmldX65Ge/XApmuLD8PnakHPM8XbxUOuUwx2Ug1tkj473Qqbz1h0OFVN0qYnOIvWnt7hkLx35uQEOqyqqGWzqBYoea9Nt2Pt9QK6xkK3wpYxPOxFYVuwcrFGuZdMossyA5l6pVFYUbd1apXtyjKFtLAjlPvZzJr04QArL4WDx5XxFJXexs/8odSN17OWK+0seIYVf6f+CTwisQ67tgdZmx5sHJdMqKB/Clii+heBV8KtGy9RZ6LiRt4FLQMYjkKVo0Zwb7cOYn/qWrGPaWOgyE9c37Mq8trBgmBYdePVNArawr5sZEVmy1SW3MvKQXSA/vGcSEvQM0ZwYraeLPFa7SprT0fDFbaEqdQx/l+TfnUKrbKT2zql0rTe9INOravysVatucChb2d6hG6G9m3zVNJZTwL3Q47aI7J/Z4KGNv3laHKl2rfpDseVFpN59GmdDclBdx2Hc541oIR95dR+C8+CIyr7yPId4yT8HA+47I4sZxjHi0McxhWhvlT95KC5o/HwXocjS7mO0K+qDqPl1O4rcM04jJ7Lkzi9GsONexFybSDRZszR4IRaqc3GOW5Th8PoLLen76FcMxC1XUVB9DWDU/zxJN53aGmsWD4YaXPNYJ2xNd5Q1wxa8VTfvGYgdy0m3qwLJLXBVJsLJLLKuym0rHIfdRvGxzsW+gLJSF4XsNp+TmZbMJtCXTeE3ckLJLE3Q1it0nLovM14GB9X6CeuWkVXg8rUIXQ2b8zIdaNLNleOloFeoV4NCvfSVxRdwEj6vWSbPqVGbOx06esGfaydP15LdrNOHVpmUUnX+eoxYehH4VtVEEQE0/KYCBxgYHMk3IesiouaI1m+acNMKIH5cGyACShjEFHAQrlkNd+DRZ7A1xNuubBedQzRlxFPCqsaSTwYi2Y8e5XCZXEFDzBn3ue5Q67g3rat+tp8tbDVwt5Z7V8BBgAtKJhXP+qrygAAAABJRU5ErkJggg==" alt="" data-v-47136a41="">
                        </div>
                    </div>
                </div>
                	<style>
.tooltip {
  position: relative;
  display: inline-block;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 140px;
  background-color: #555;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 5px;
  position: absolute;
  z-index: 1;
  bottom: 150%;
  left: 50%;
  margin-left: -75px;
  opacity: 0;
  transition: opacity 0.3s;
}

.tooltip .tooltiptext::after {
  content: "";
  position: absolute;
  top: 100%;
  left: 50%;
  margin-left: -5px;
  border-width: 5px;
  border-style: solid;
  border-color: #555 transparent transparent transparent;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
  opacity: 1;
}
</style>

          	<div style="display:none;">
<input type="text" value="{{('').''.auth()->user()->ref_id}}" id="myInpu">
</div>

	<div style="display:none;">
<input type="text" value="{{url('tid').'?code='.auth()->user()->ref_id}}" id="myInput">
</div>


	<script>
function myFunctio() {
  var copyText = document.getElementById("myInpu");
  copyText.select();
  copyText.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(copyText.value);
  
  var tooltip = document.getElementById("myToolti");
  tooltip.innerHTML = "Copied "  ;
}

function outFun() {
  var tooltip = document.getElementById("myToolti");
  tooltip.innerHTML = "Copy";
}
</script>
	
<script>
function myFunction() {
  var copyText = document.getElementById("myInput");
  copyText.select();
  copyText.setSelectionRange(0, 99999);
  navigator.clipboard.writeText(copyText.value);
  
  var tooltip = document.getElementById("myTooltip");
  tooltip.innerHTML = "Copied "  ;
}

function outFunc() {
  var tooltip = document.getElementById("myTooltip");
  tooltip.innerHTML = "Copy";
}
</script>
                <div class="taskmain" data-v-47136a41="" bis_skin_checked="1">
                    <div class="v-invite-wrap" data-v-47136a41="" bis_skin_checked="1">
                        <div class="v-invite-qr g-flex-justify-center" data-v-47136a41="" bis_skin_checked="1"><img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAHgAAAB4CAYAAAA5ZDbSAAAAAXNSR0IArs4c6QAAFCRJREFUeF7tXWWsHUUUnhZ391Jci7uUYgUSIEBxQosVLxIsuKcNLqFAsGDBXYK1FBosQKCUUqRIcNcCxSn5lnum3523c+7ZvXv7Xm/n/Hr3zeyZ2Tk7Z2aOfNNt4sSJE12ith2BbknAbSvb7MWSgNtbvknAbS7fjgLeaaed3LvvvtuS955pppnciy++aOK9yiqr5NZbYokl3AMPPODLtthiC/fVV19lvwcMGOCOO+643OcOOugg98ILL2Rl66+/vrvqqqt8PW4Lz4NPUWIeF110kevbt28ui3XXXdf99ttvRdmb6i+zzDLunnvuqavbQUWjo2PGjDExLFpplllmcb/88ovpsW7duuXWW2GFFdybb77pyxZddFH36aefZr+POuooh8HNo6222so98cQTWdGWW27pHn/8cV+N28Lz4FOUmMfdd9/tMFHyaNZZZ3W//vprUfam+iuvvLJ7/fXXk4CTgGszeOmll3a9e/c2fT2xSqNHj3ajRo3KiovM4H333TeX5cwzz+zWXnttX3b00Ue7H374obIZvMcee2QzPI/69evn5phjjtwy7u+gQYPcWmut1XAGr7766m7VVVdtanyfffZZ995772U8Cs/gffbZx11//fVNdeCss85yp59+emEBxxp966233IorrphbXIWK1l4WSwOWiGaIVfSZZ57pTjvttGbYOXxYN9xwQxKwdQ1OAi74vaUZXD9gXXoGx3a2ocx//PFHv1ZpAt5www3d888/nz2OXSd2n0LWtj755BPXo0eP7LGLL77YYU3OI+yaZW3Fbhozuhnaf//93TXXXNOwvxtssIF77rnnfL2YgH/66Sc355xzmrrE1uVKVbR10JOAJ8kpCTjN4OxraMsZ/OSTT7pvv/02e0GoWahsoTvuuMOkrrbbbjsHCxlo3Lhx/kiG37vvvrvnoano22+/3de76aab3COPPJL9nnvuud0VV1zhy4455hj32WefZb+XXHLJuuMa9xfLxDrrrJPVm3feed3mm28+dapokwSbqMRLiiZgXtMgHKzl8tFhjRfC8QzHtEZktWTxMaktZ3CjgWq2PAk4x13ItujQ0FH1JguzQWzTc801l4PlLI8+/PBD98033zSU94ILLuhgmxbi/l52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" data-v-47136a41="" style="display: inline-block;">
                        </div>
                        <div class="v-invite-links" data-v-47136a41="" bis_skin_checked="1">
                            <div class="v-invite-link-title" data-v-47136a41="" bis_skin_checked="1">Invitation link
                            </div>
                            <div class="v-invite-link-wrap g-flex-justify-between g-flex-align-center"
                                data-v-47136a41="" bis_skin_checked="1">
                                <div class="v-invite-link-text g-flex-1" data-v-47136a41="" bis_skin_checked="1">
                              {{url('tid').'?code='.auth()->user()->ref_id}}</div><img id="myToolti"      onclick="myFunctio()" onmouseout="outFun()" src="{{asset ('chain/invite/img/common/copy.png')}}" alt="" data-v-47136a41="">
                            </div>
                        </div>
                        <div class="v-invite-links" data-v-47136a41="" bis_skin_checked="1">
                            <div class="v-invite-link-title" data-v-47136a41="" bis_skin_checked="1">Invitation code
                            </div>
                            <div class="v-invite-link-wrap g-flex-justify-between g-flex-align-center"
                                data-v-47136a41="" bis_skin_checked="1">
                                <div class="v-invite-link-text g-flex-1" data-v-47136a41="" bis_skin_checked="1">{{('').''.auth()->user()->ref_id}}
                                </div><img id="myTooltip"      onclick="myFunction()" onmouseout="outFunc()" src="{{asset ('chain/invite/img/common/copy.png')}}" alt="" data-v-47136a41="">
                            </div>
                        </div>
                    </div>
                    <div class="taskcom-box" data-v-47136a41="" bis_skin_checked="1">
                        <div class="taskli" data-v-47136a41="" bis_skin_checked="1">
                            <div class="taskliimg-box" data-v-47136a41="" bis_skin_checked="1">
                                <div class="tasklititle" data-v-47136a41="" bis_skin_checked="1"><img class="liwu" src="{{asset ('chain/invite/images/liwu.png')}}" data-v-47136a41=""> Lottery Roulette
                                </div>
                            </div>
                            <div class="tasklitext-box" data-v-47136a41="" bis_skin_checked="1">
                                <div class="tasklimintitle" data-v-47136a41="" bis_skin_checked="1">Task&nbsp;1&nbsp;( 0
                                    ) </div>
                                <div class="tasklicomtext" data-v-47136a41="" bis_skin_checked="1">
                                    <div data-v-47136a41="" bis_skin_checked="1">Activity Name: 100 USDT Cash Wheel
                                        Activity time: long-term effective
                                        Rules of participation:
                                        Participation method: Register to get a lottery opportunity; each time you
                                        directly invite a valid recharge, you will get a lottery opportunity
                                        Lottery bonus: The winning amount must be accumulated to 100usdt before it can
                                        be withdrawn (the bonus cannot be accumulated with the user account balance)
                                        Bonus collection and withdrawal: After the prize money obtained in the lottery
                                        reaches 100 USDT, you can apply for withdrawal
                                        Note: The account needs to be verified in real name. Once cheating is found, all
                                        rewards will be recovered and added to the blacklist.
                                        Other terms: The final right to interpret the event belongs to EDTCHAIN. Users
                                        participate in the event and agree to comply with the activity rules.</div>
                                </div>
                                <!---->
                            </div>
                        </div>
                 
            <div class="c_loading" color="#F9436B" data-v-581a27a5="" style="display: none;" bis_skin_checked="1">
                <div class="van-loading van-loading--circular c-loading-content" aria-live="polite" aria-busy="true"
                    data-v-581a27a5="" bis_skin_checked="1">
                    <span class="van-loading__spinner van-loading__spinner--circular" style="color: rgb(248, 248, 248);"><svg class="van-loading__circular" viewBox="25 25 50 50"><circle cx="50" cy="50" r="20" fill="none"></circle></svg></span>
                    <!---->
                </div>
            </div>
        </div>
    </div>



</body>

</html>