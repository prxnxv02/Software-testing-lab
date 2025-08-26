import java.util.Arrays;
import java.util.Scanner;

public class substring {
    public static void main(String[] args) {
        Scanner sc= new Scanner(System.in);

        String str1 = sc.next();
        String str2 = sc.next();


        int n = str1.length();
        int m =str2.length();

        int[][] dp=new int[n+1][m+1];
        for(int i=0;i<=n;i++){
            Arrays.fill(dp[i] , 0);

        }
        int max=0;
        for(int i=1;i<=n;i++){
            for(int j=1;j<=m;j++){
                if(str1.charAt(i-1) == str2.charAt(j-1)){
                    dp[i][j] =dp[i-1][j-1]+1;
                    max=Math.max(max,dp[i][j]);
                }
            }
        }
        System.out.println(max);
        // for(int i=0;i<=n;i++){
        //     for(int j=0;j<=m;j++){
        //         System.out.print(dp[i][j] +" ");
        //     }
        // }

        
    }
}
